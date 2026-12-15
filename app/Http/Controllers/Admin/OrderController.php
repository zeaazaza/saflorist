<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Order, Payment, Product, User};
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Hash};
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function __construct(private OrderService $svc) {}

    public function index(Request $r)
    {
        $q = Order::with('user')->latest();
        if ($r->filled('status')) $q->where('status', $r->status);
        if ($r->filled('q')) {
            $q->where(fn ($w) => $w->where('code', 'like', "%{$r->q}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$r->q}%")));
        }
        $counts = Order::select('status', DB::raw('count(*) c'))->groupBy('status')->pluck('c', 'status');
        return view('admin.orders.index', [
            'orders' => $q->paginate(10)->withQueryString(),
            'counts' => $counts,
        ]);
    }

    public function show(Order $order)
    {
        $order->load('user', 'items.product', 'logs', 'payments');
        return view('admin.orders.show', compact('order'));
    }

    public function status(Request $r, Order $order)
    {
        $allowed = array_merge(OrderService::NEXT[$order->status] ?? [], $order->status !== 'selesai' ? ['dibatalkan'] : []);
        $d = $r->validate(['status' => ['required', Rule::in($allowed)], 'note' => 'nullable|string|max:200']);
        $this->svc->changeStatus($order, $d['status'], $d['note'] ?? null);
        return back()->with('ok', 'Status diperbarui.');
    }

    // Ongkir + harga final (pesanan custom).
    // Begitu harga final (subtotal) > 0 tersimpan, pesanan ditandai price_confirmed = true.
    // Sisi pelanggan (orders/show & profile/show) membaca flag ini; tanpa ini halaman riwayat
    // pesanan tetap menampilkan "Menunggu penetapan admin" walau harga sudah diisi.
    public function price(Request $r, Order $order)
    {
        $d = $r->validate(['shipping_fee' => 'required|integer|min:0', 'subtotal' => 'nullable|integer|min:0']);

        DB::transaction(function () use ($d, $order) {
            $baruDikonfirmasi = ! $order->price_confirmed;

            $order->shipping_fee = $d['shipping_fee'];
            if ($order->order_type === 'custom' && isset($d['subtotal'])) $order->subtotal = $d['subtotal'];
            if ((int) $order->subtotal > 0) $order->price_confirmed = true;
            $order->save();
            $this->svc->recalcTotal($order);

            if ($baruDikonfirmasi && $order->price_confirmed) {
                $order->logs()->create([
                    'status'     => $order->status,
                    'note'       => 'Harga final ditetapkan Rp' . number_format($order->total, 0, ',', '.'),
                    'created_by' => Auth::id(),
                ]);
            }
        });

        return back()->with('ok', 'Harga & ongkir disimpan.');
    }

    // Catat pembayaran tunai / QRIS oleh kasir.
    public function pay(Request $r, Order $order)
    {
        $d = $r->validate([
            'method' => ['required', Rule::in(['tunai', 'qris'])],
            'amount' => 'required|integer|min:1',
            'note'   => 'nullable|string|max:200',
        ]);

        DB::transaction(function () use ($order, $d) {
            // Kunci baris supaya dua kasir tidak mencatat bersamaan.
            $o = Order::lockForUpdate()->findOrFail($order->id);
            $sisa = $o->total - $o->paid_amount;

            abort_if($o->status === 'dibatalkan', 422, 'Pesanan sudah dibatalkan.');
            abort_if($sisa <= 0, 422, 'Pesanan sudah lunas.');
            abort_if($d['amount'] > $sisa, 422, 'Nominal melebihi sisa tagihan (Rp' . number_format($sisa, 0, ',', '.') . ').');

            Payment::create([
                'order_id'    => $o->id,
                'amount'      => $d['amount'],
                'method'      => $d['method'],
                'status'      => 'berhasil',
                'note'        => $d['note'] ?? null,
                'verified_by' => Auth::id(),
                'paid_at'     => now(),
            ]);

            $o->paid_amount += $d['amount'];
            $o->payment_status = $o->paid_amount >= $o->total ? 'lunas' : 'dp';
            $o->save();

            $o->logs()->create([
                'status'     => $o->status,
                'note'       => 'Pembayaran ' . strtoupper($d['method']) . ' Rp' . number_format($d['amount'], 0, ',', '.') . ' dicatat kasir',
                'created_by' => Auth::id(),
            ]);
        });

        return back()->with('ok', 'Pembayaran dicatat.');
    }

    public function substitute(Request $r, Order $order)
    {
        $d = $r->validate(['substitute_note' => 'required|string|max:300']);
        $order->update($d + ['substitute_status' => 'menunggu']);
        $order->logs()->create(['status' => $order->status, 'note' => 'Usulan bunga pengganti: ' . $d['substitute_note'], 'created_by' => Auth::id()]);
        return back()->with('ok', 'Usulan dikirim ke pelanggan.');
    }

    public function create()
    {
        return view('admin.orders.create', ['products' => Product::where('is_active', true)->orderBy('name')->get(['id', 'name', 'price_start'])]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100', 'phone' => 'required|string|max:20',
            'fulfillment' => 'required|in:ambil,antar', 'address' => 'required_if:fulfillment,antar|nullable|string',
            'schedule_at' => 'required|date', 'shipping_fee' => 'nullable|integer|min:0', 'notes' => 'nullable|string',
            'items' => 'required|array|min:1', 'items.*.product_id' => 'required|exists:products,id', 'items.*.qty' => 'required|integer|min:1',
        ]);
        $order = DB::transaction(function () use ($d) {
            $phone = OrderService::phone($d['phone']);
            $user = User::firstOrCreate(['phone' => $phone], [
                'name' => $d['name'], 'email' => "wa{$phone}@manual.local",
                'password' => Hash::make(Str::random(16)), 'role' => 'pelanggan',
            ]);
            $products = Product::with('category')->findMany(collect($d['items'])->pluck('product_id'))->keyBy('id');
            $sub = 0; $rows = [];
            foreach ($d['items'] as $i) {
                $p = $products[$i['product_id']];
                $sub += $p->price_start * $i['qty'];
                $rows[] = [
                    'product_id'    => $p->id,
                    'name'          => $p->name,
                    'category_name' => $p->category->name ?? 'Katalog',
                    'qty'           => $i['qty'],
                    'price'         => $p->price_start,
                    'subtotal'      => $p->price_start * $i['qty'],
                ];
            }
            $fee = $d['fulfillment'] === 'antar' ? ($d['shipping_fee'] ?? 0) : 0;
            $o = Order::create([
                'code' => OrderService::makeCode(), 'user_id' => $user->id, 'order_type' => 'manual',
                'fulfillment' => $d['fulfillment'], 'schedule_at' => $d['schedule_at'], 'address' => $d['address'] ?? null,
                'subtotal' => $sub, 'shipping_fee' => $fee, 'total' => $sub + $fee, 'paid_amount' => 0,
                'payment_status' => 'belum', 'status' => 'dikonfirmasi', 'notes' => $d['notes'] ?? null,
            ]);
            $o->items()->createMany($rows);
            $o->logs()->create(['status' => 'dikonfirmasi', 'note' => 'Pesanan manual (kasir)', 'created_by' => Auth::id()]);
            return $o;
        });
        return redirect()->route('admin.orders.show', $order)->with('ok', "Pesanan {$order->code} dibuat.");
    }
}