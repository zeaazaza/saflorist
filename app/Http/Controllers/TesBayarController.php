<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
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

    // pembayaran pesanan sungguhan
    public function show(Order $order)
    {
        abort_unless((int) $order->user_id === (int) Auth::id(), 403);
        abort_unless($order->price_confirmed, 403, 'Harga pesanan belum dikonfirmasi.');

        $sisa = (int) $order->total - (int) $order->paid_amount;
        abort_if($sisa <= 0, 404, 'Pesanan sudah lunas.');

        $amount = ($order->dp_required && (int) $order->paid_amount === 0)
            ? (int) ceil($order->total * 0.5)
            : $sisa;

        // Pakai ulang record payment pending yang sudah ada agar tidak menumpuk
        $payment = Payment::where('order_id', $order->id)
            ->where('status', 'pending')
            ->where('amount', $amount)
            ->latest('id')
            ->first();

        $midtransOrderId = $order->code . '-' . time();

        if ($payment) {
            $payment->update([
                'method'            => 'midtrans',
                'midtrans_order_id' => $midtransOrderId,
            ]);
        } else {
            $payment = Payment::create([
                'order_id'          => $order->id,
                'amount'            => $amount,
                'method'            => 'midtrans',
                'midtrans_order_id' => $midtransOrderId,
                'status'            => 'pending',
            ]);
        }

        $this->setupMidtrans();

        $snapToken = Snap::getSnapToken([
            'transaction_details' => [
                'order_id'     => $payment->midtrans_order_id,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => $order->user->name,
                'email'      => $order->user->email,
            ],
        ]);

        return view('tes_bayar', [
            'orderId'   => $order->code,
            'orderDbId' => $order->id,
            'amount'    => $amount,
            'snapToken' => $snapToken,
        ]);
    }
}