<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    // Kelompok tab ala Shopee.
    public const TABS = [
        ''         => ['Semua', null],
        'konfirm'  => ['Konfirmasi', ['menunggu_konfirmasi', 'dikonfirmasi']],
        'bayar'    => ['Bayar', ['menunggu_pembayaran']],
        'proses'   => ['Diproses', ['dp_diterima', 'lunas', 'diproses']],
        'siap'     => ['Siap', ['siap']],
        'selesai'  => ['Selesai', ['selesai']],
        'batal'    => ['Dibatalkan', ['dibatalkan']],
    ];

    // /lacak dan /pesanan: daftar pesanan langsung tampil, tanpa input kode.
    public function home(Request $r)
    {
        if (auth()->check()) $base = auth()->user()->orders();
        elseif (app()->isLocal()) $base = Order::query(); // demo lokal saja
        else $base = Order::whereRaw('1 = 0'); // tamu di produksi: menu tetap tampil, isi kosong

        $byStatus = (clone $base)->reorder()->selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status');
        $counts = collect(self::TABS)->map(fn ($t) => $t[1] ? collect($t[1])->sum(fn ($s) => $byStatus[$s] ?? 0) : $byStatus->sum());

        $tab = array_key_exists($r->tab, self::TABS) ? (string) $r->tab : '';
        $q = $base->with('items.product', 'logs')->latest();
        if (self::TABS[$tab][1]) $q->whereIn('status', self::TABS[$tab][1]);

        return view('tracking.index', ['orders' => $q->paginate(8)->withQueryString(), 'tab' => $tab, 'counts' => $counts, 'tabs' => self::TABS]);
    }

    public function show(string $code)
    {
        $order = Order::where('code', $code)->firstOrFail();
        $owner = auth()->check() && auth()->id() === $order->user_id || app()->isLocal();
        return $this->render($order, $owner);
    }

    private function render(Order $order, bool $owner)
    {
        $order->load('user', 'items.product', 'logs');
        return view('tracking.show', ['order' => $order, 'owner' => $owner]);
    }

    public function answerSubstitute(Request $r, Order $order)
    {
        abort_unless($order->user_id === $r->user()->id && $order->substitute_status === 'menunggu', 403);
        $ok = $r->validate(['answer' => 'required|in:disetujui,ditolak'])['answer'];
        $order->update(['substitute_status' => $ok]);
        $order->logs()->create(['status' => $order->status, 'note' => 'Pelanggan ' . ($ok === 'disetujui' ? 'menyetujui' : 'menolak') . ' bunga pengganti', 'created_by' => $r->user()->id]);
        return back()->with('ok', 'Jawaban terkirim.');
    }
}
