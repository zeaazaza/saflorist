<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    public function notification(Request $request, OrderService $svc)
    {
        // 1. Verifikasi signature
        $signature = hash('sha512',
            $request->order_id .
            $request->status_code .
            $request->gross_amount .
            config('midtrans.server_key')
        );

        if (!hash_equals($signature, (string) $request->signature_key)) {
            Log::warning('Midtrans: signature tidak cocok', $request->all());
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // 2. Cari payment lewat ID yang dikirim ke Midtrans
        $payment = Payment::where('midtrans_order_id', $request->order_id)->first();

        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        // 3. Nominal harus sama dengan yang diminta
        if ((int) round((float) $request->gross_amount) !== (int) $payment->amount) {
            Log::warning('Midtrans: nominal tidak cocok', $request->all());
            return response()->json(['message' => 'Amount mismatch'], 400);
        }

        // 4. Terapkan status (logika yang sama dengan pengecekan manual ke Midtrans)
        $svc->applyPayment($payment, $request->transaction_status, $request->fraud_status);

        return response()->json(['message' => 'OK']);
    }
}