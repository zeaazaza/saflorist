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
                $order->paid_amount += $payment->amount;
                $order->payment_status = $order->paid_amount >= $order->total ? 'lunas' : 'dp';

                // status pesanan: DP 50% masuk -> dp_diterima (admin bisa langsung memproses),
                // lunas -> lunas. Pesanan yang sudah diproses/dibatalkan tidak diubah.
                $statusLama = $order->status;
                if (in_array($statusLama, ['menunggu_konfirmasi', 'dikonfirmasi', 'menunggu_pembayaran', 'dp_diterima'], true)) {
                    $order->status = $order->payment_status === 'lunas' ? 'lunas' : 'dp_diterima';
                }
                $order->save();

                $sisa = max(0, $order->total - $order->paid_amount);
                $note = 'Pembayaran Midtrans Rp' . number_format($payment->amount, 0, ',', '.') . ' berhasil';
                if ($sisa > 0) {
                    $note .= '. DP diterima, sisa Rp' . number_format($sisa, 0, ',', '.') . ' dilunasi sebelum pesanan diambil/diantar';
                } else {
                    $note .= '. Pesanan lunas';
                }
                if ($statusLama === 'dibatalkan') {
                    $note .= ' (masuk setelah pesanan dibatalkan, DP tidak dikembalikan)';
                }

                // catat di timeline pesanan (seperti pembayaran kasir)
                $order->logs()->create([
                    'status'     => $order->status,
                    'note'       => $note,
                    'created_by' => null,
                ]);
            } elseif (in_array($status, ['deny', 'expire', 'cancel']) && $payment->status === 'pending') {
                $payment->update(['status' => 'gagal']);
            }
        });

        return response()->json(['message' => 'OK']);
    }
}