<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    public function notification(Request $request)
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

        // 4. Update status (dikunci supaya notifikasi ganda tidak dihitung dua kali)
        DB::transaction(function () use ($request, $payment) {
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->first();

            $status = $request->transaction_status;
            $paid = $status === 'settlement'
                || ($status === 'capture' && $request->fraud_status === 'accept');

            if ($paid && $payment->status !== 'berhasil') {
                $payment->update(['status' => 'berhasil', 'paid_at' => now()]);

                $order = $payment->order;
                $order->paid_amount = (int) $order->paid_amount + (int) $payment->amount;
                $isLunas = $order->paid_amount >= (int) $order->total;

                $order->payment_status = $isLunas ? 'lunas' : 'dp';
                $order->payment_method = 'midtrans';

                // Sinkronkan status utama pesanan jika masih dalam tahap menunggu pembayaran
                $waitingStatuses = ['menunggu_konfirmasi', 'dikonfirmasi', 'menunggu_pembayaran', 'dp_diterima'];
                if (in_array($order->status, $waitingStatuses, true)) {
                    $order->status = $isLunas ? 'lunas' : 'dp_diterima';
                }

                $order->save();

                // catat di timeline pesanan (seperti pembayaran kasir)
                $order->logs()->create([
                    'status'     => $order->status,
                    'note'       => 'Pembayaran Midtrans Rp' . number_format($payment->amount, 0, ',', '.') . ' berhasil',
                    'created_by' => null,
                ]);
            } elseif (in_array($status, ['deny', 'expire', 'cancel'], true) && $payment->status === 'pending') {
                $payment->update(['status' => 'gagal']);
            }
        });

        return response()->json(['message' => 'OK']);
    }
}