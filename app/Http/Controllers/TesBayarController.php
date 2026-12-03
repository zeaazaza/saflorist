<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Midtrans\Config;
use Midtrans\Snap;
use Illuminate\Support\Facades\Auth;

class TesBayarController extends Controller
{
    private function setupMidtrans(): void
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    // tes cepat tanpa database
    public function index()
    {
        $this->setupMidtrans();

        $orderId = 'TEST-' . time();
        $amount = 145000;

        $snapToken = Snap::getSnapToken([
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => 'Budi',
                'email' => 'budi@example.com',
            ],
        ]);

        return view('tes_bayar', [
            'snapToken' => $snapToken,
            'orderId' => $orderId,
            'amount' => $amount,
        ]);
    }

    // pembayaran pesanan sungguhan
    public function show(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);
        abort_unless($order->price_confirmed, 403, 'Harga pesanan belum dikonfirmasi.');

        $sisa = $order->total - $order->paid_amount;
        abort_if($sisa <= 0, 404, 'Pesanan sudah lunas.');

        $amount = ($order->dp_required && $order->paid_amount == 0)
            ? (int) ceil($order->total * 0.5)
            : $sisa;

        $payment = Payment::create([
            'order_id'          => $order->id,
            'amount'            => $amount,
            'method'            => 'midtrans',
            'midtrans_order_id' => $order->code . '-' . time(),
            'status'            => 'pending',
        ]);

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