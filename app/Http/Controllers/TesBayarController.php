<?php

namespace App\Http\Controllers;

use Midtrans\Config;
use Midtrans\Snap;

class TesBayarController extends Controller
{
    public function index()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $orderId = 'TEST-' . time();
        $amount = 145000;

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => 'Budi',
                'email' => 'budi@example.com',
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return view('tes_bayar', [
            'snapToken' => $snapToken,
            'orderId' => $orderId,
            'amount' => $amount,
        ]);
    }
}