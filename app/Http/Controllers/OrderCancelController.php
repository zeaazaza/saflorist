<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderCancelController extends Controller
{
    /**
     * Pelanggan membatalkan pesanan.
     * - Belum bayar DP: batal biasa.
     * - Sudah bayar DP: pesanan batal, DP hangus (tidak dikembalikan).
     */
    public function __invoke(Order $order, OrderService $svc)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $msg = DB::transaction(function () use ($order, $svc) {
            $o = Order::lockForUpdate()->findOrFail($order->id);

            if (in_array($o->status, ['dibatalkan', 'selesai'], true)) {
                return ['err', 'Pesanan ini sudah tidak bisa dibatalkan.'];
            }

            $paid = (int) $o->paid_amount;
            $note = $paid > 0
                ? 'Dibatalkan oleh pelanggan. DP Rp' . number_format($paid, 0, ',', '.') . ' hangus (tidak dikembalikan)'
                : 'Dibatalkan oleh pelanggan sebelum membayar DP';

            $svc->changeStatus($o, 'dibatalkan', $note);

            // tagihan Midtrans yang belum dibayar ikut ditutup
            Payment::where('order_id', $o->id)->where('status', 'pending')->update(['status' => 'gagal']);

            return ['ok', $paid > 0
                ? 'Pesanan dibatalkan. DP yang sudah dibayar hangus sesuai aturan.'
                : 'Pesanan dibatalkan.'];
        });

        return redirect()->route('orders.show', $order)->with($msg[0] === 'ok' ? 'success' : 'error', $msg[1]);
    }
}