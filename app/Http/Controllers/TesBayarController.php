<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\DownPaymentService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Midtrans\Config;
use Midtrans\Snap;

class TesBayarController extends Controller
{
    private function setupMidtrans(): void
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    /**
     * Hitung tagihan. Aturan: DP 50% dibayar dulu, sisa 50% dilunasi kemudian.
     * Selama uang masuk < DP, tagihan sekarang = kekurangan DP (pelanggan wajib setuju aturan DP).
     * Setelah DP masuk, tagihan sekarang = sisa pelunasan.
     */
    private function hitung(Order $order): array
    {
        $svc    = new DownPaymentService();
        $total  = (int) $order->total;
        $paid   = (int) $order->paid_amount;
        $dp     = $svc->amount($total);
        $sisa   = $svc->balance($total, $paid);
        $isDp   = $paid < $dp;

        return [
            'total'    => $total,
            'dp'       => $dp,
            'paid'     => $paid,
            'sisa'     => $sisa,
            'isDp'     => $isDp,
            'amount'   => $isDp ? $dp - $paid : $sisa,
            // sisa yang masih harus dilunasi setelah tagihan sekarang dibayar
            'sisaNanti' => $isDp ? $total - $dp : 0,
        ];
    }

    private function authorizeOrder(Order $order): void
    {
        abort_unless($order->user_id === Auth::id(), 403);
        abort_unless($order->price_confirmed, 403, 'Harga pesanan belum dikonfirmasi.');
        abort_if(in_array($order->status, ['dibatalkan', 'selesai'], true), 404, 'Pesanan sudah ditutup.');
    }

    // halaman bayar: hanya menampilkan rincian, token Midtrans dibuat setelah pelanggan setuju
    public function show(Order $order)
    {
        $this->authorizeOrder($order);
        $h = $this->hitung($order);
        abort_if($h['sisa'] <= 0, 404, 'Pesanan sudah lunas.');

        return view('tes_bayar', [
            'orderId'   => $order->code,
            'orderDbId' => $order->id,
            'h'         => $h,
        ]);
    }

    // dipanggil lewat fetch saat tombol bayar ditekan: cek persetujuan DP, lalu buat token Snap
    public function token(Request $request, Order $order)
    {
        $this->authorizeOrder($order);
        $h = $this->hitung($order);
        abort_if($h['sisa'] <= 0, 422, 'Pesanan sudah lunas.');

        // pelanggan boleh memilih: DP 50% dulu, atau langsung lunas
        $lunas = ! $h['isDp'] || $request->input('type') === 'lunas';
        $amount = $lunas ? $h['sisa'] : $h['amount'];

        if (! $lunas) {
            $request->validate(['agree' => 'accepted'], [
                'agree.accepted' => 'Centang persetujuan aturan DP dulu sebelum membayar.',
            ]);
        }

        $payment = Payment::create([
            'order_id'          => $order->id,
            'amount'            => $amount,
            'method'            => 'midtrans',
            'midtrans_order_id' => $order->code . '-' . time(),
            'status'            => 'pending',
        ]);

        if ($h['isDp']) {
            $order->logs()->create([
                'status'     => $order->status,
                'note'       => $lunas
                    ? 'Pelanggan memilih bayar lunas (Rp' . number_format($amount, 0, ',', '.') . ')'
                    : 'Pelanggan menyetujui aturan DP 50% (DP Rp' . number_format($amount, 0, ',', '.') . ')',
                'created_by' => Auth::id(),
            ]);
        }

        $this->setupMidtrans();

        $snapToken = Snap::getSnapToken([
            'transaction_details' => [
                'order_id'     => $payment->midtrans_order_id,
                'gross_amount' => $amount,
            ],
            // tujuan setelah popup selesai / ditutup (menimpa pengaturan redirect di dashboard Midtrans)
            'callbacks' => [
                'finish'   => route('orders.show', $order),
                'unfinish' => route('orders.show', $order),
                'error'    => route('orders.show', $order),
            ],
            'customer_details' => [
                'first_name' => $order->user->name,
                'email'      => $order->user->email,
            ],
        ]);

        return response()->json(['token' => $snapToken, 'amount' => $amount]);
    }

    // Dipanggil halaman bayar setelah popup Snap selesai: server bertanya ke Midtrans supaya
    // pembayaran langsung tercatat walau webhook tidak sampai ke hosting.
    public function sync(Order $order, OrderService $svc)
    {
        abort_unless($order->user_id === Auth::id(), 403);
        $svc->syncPending($order);

        return response()->json(['ok' => true, 'paid_amount' => (int) $order->fresh()->paid_amount]);
    }
}