<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentNotificationController extends Controller
{
    public function handle(Request $request)
    {
        $signature = hash('sha512',
            $request->order_id .
            $request->status_code .
            $request->gross_amount .
            config('midtrans.server_key')
        );

        if ($signature !== $request->signature_key) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $status = match ($request->transaction_status) {
            'settlement', 'capture' => 'paid',
            'pending' => 'pending',
            'expire' => 'expired',
            default => 'failed',
        };

        Payment::where('order_code', $request->order_id)->update([
            'status' => $status,
            'method' => $request->payment_type,
            'transaction_id' => $request->transaction_id,
            'paid_at' => $status === 'paid' ? now() : null,
        ]);

        return response()->json(['message' => 'OK']);
    }
}