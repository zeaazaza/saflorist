<?php
namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Transaction;
use Throwable;

class OrderService
{
    // key => [label, ikon Bootstrap Icons, kelas warna]
    public const STATUS = [
        'menunggu_konfirmasi' => ['Menunggu Konfirmasi', 'bi-hourglass-split', 'warn'],
        'dikonfirmasi'        => ['Dikonfirmasi', 'bi-check2-circle', 'info'],
        'menunggu_pembayaran' => ['Menunggu Pembayaran', 'bi-wallet2', 'warn'],
        'dp_diterima'         => ['DP Diterima', 'bi-cash-coin', 'ok'],
        'lunas'               => ['Lunas', 'bi-patch-check', 'ok'],
        'diproses'            => ['Sedang Diproses', 'bi-flower1', 'info'],
        'siap'                => ['Siap Diambil / Dikirim', 'bi-box2-heart', 'ok'],
        'selesai'             => ['Selesai', 'bi-bag-check', 'done'],
        'dibatalkan'          => ['Dibatalkan', 'bi-x-circle', 'bad'],
    ];

    // Status berikutnya yang boleh dipilih admin.
    public const NEXT = [
        'menunggu_konfirmasi' => ['dikonfirmasi'],
        'dikonfirmasi'        => ['menunggu_pembayaran'],
        'menunggu_pembayaran' => ['dp_diterima', 'lunas'],
        'dp_diterima'         => ['lunas', 'diproses'],
        'lunas'               => ['diproses'],
        'diproses'            => ['siap'],
        'siap'                => ['selesai'],
    ];

    public const STAGES = ['Dipesan', 'Dikonfirmasi', 'Diproses', 'Siap', 'Selesai'];
    private const STAGE_OF = [
        'menunggu_konfirmasi' => 0,
        'dikonfirmasi'        => 1,
        'menunggu_pembayaran' => 1,
        'dp_diterima'         => 1,
        'lunas'               => 1,
        'diproses'            => 2,
        'siap'                => 3,
        'selesai'             => 4,
    ];

    // Normalisasi format status lama (Title Case / Inggris) ke kunci standar
    public static function normalizeStatus(?string $s): string
    {
        $key = strtolower(str_replace(' ', '_', trim((string) $s)));
        return match ($key) {
            'pending', 'waiting_confirmation' => 'menunggu_konfirmasi',
            'confirmed'                       => 'dikonfirmasi',
            'processing'                      => 'diproses',
            'ready'                           => 'siap',
            'completed'                       => 'selesai',
            'cancelled'                       => 'dibatalkan',
            default                           => $key ?: 'menunggu_konfirmasi',
        };
    }

    public static function meta(?string $s): array
    {
        $key = self::normalizeStatus($s);
        return self::STATUS[$key] ?? [$s ?? 'Menunggu Konfirmasi', 'bi-dot', 'info'];
    }

    public static function stage(?string $s): int
    {
        $key = self::normalizeStatus($s);
        return self::STAGE_OF[$key] ?? 0;
    }

    public static function makeCode(): string
    {
        $p = 'FLR-' . now()->format('Ymd') . '-';
        $n = Order::where('code', 'like', $p . '%')->lockForUpdate()->count() + 1;
        return $p . str_pad($n, 3, '0', STR_PAD_LEFT);
    }

    public function changeStatus(Order $o, string $status, ?string $note = null): void
    {
        $normalized = self::normalizeStatus($status);
        DB::transaction(function () use ($o, $normalized, $note) {
            $o->update(['status' => $normalized]);
            $o->logs()->create([
                'status'     => $normalized,
                'note'       => $note,
                'created_by' => Auth::id(),
            ]);
            // Hook Anggota 4: kurangi stok otomatis saat $normalized === 'diproses'.
        });
    }

    public function recalcTotal(Order $o): void
    {
        $o->update(['total' => $o->subtotal + $o->shipping_fee]);
    }

    public static function phone(?string $p): string
    {
        $p = preg_replace('/\D/', '', (string) $p);
        return str_starts_with($p, '0') ? '62' . substr($p, 1) : $p;
    }

    private static function wa(string $number, string $text): string
    {
        return 'https://wa.me/' . self::phone($number) . '?text=' . rawurlencode($text);
    }

    public static function csLink(): string
    {
        $no = DB::table('settings')->where('key', 'wa_number')->value('value');
        return 'https://wa.me/' . self::phone((string) $no)
            . '?text=' . rawurlencode('Halo Saflorist, saya ingin bertanya.');
    }

    public static function waToStore(Order $o): string
    {
        $no = DB::table('settings')->where('key', 'wa_number')->value('value');
        return self::wa((string) $no, "Halo, saya ingin menanyakan pesanan {$o->code} (" . self::meta($o->status)[0] . ").");
    }

    public static function waToCustomer(Order $o): string
    {
        $t = "Halo {$o->user->name}, pesanan {$o->code} saat ini: " . self::meta($o->status)[0]
           . ". Total Rp" . number_format($o->total, 0, ',', '.') . '.';
        if ($o->substitute_status === 'menunggu') {
            $t .= " Kami mengusulkan bunga pengganti: {$o->substitute_note}. Apakah setuju?";
        }
        return self::wa((string) $o->user->phone, $t);
    }

    // ---------- Pembayaran Midtrans ----------

    /** Terapkan status Midtrans ke satu payment. Dipakai webhook DAN pengecekan manual; aman dipanggil berulang. */
    public function applyPayment(Payment $payment, ?string $txStatus, ?string $fraud = null): void
    {
        DB::transaction(function () use ($payment, $txStatus, $fraud) {
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->first();
            if (! $payment) {
                return;
            }

            $paid = $txStatus === 'settlement'
                || ($txStatus === 'capture' && ($fraud === null || $fraud === 'accept'));

            if ($paid && $payment->status !== 'berhasil') {
                $payment->update(['status' => 'berhasil', 'paid_at' => now()]);

                $order = Order::whereKey($payment->order_id)->lockForUpdate()->first();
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

                $order->logs()->create([
                    'status'     => $order->status,
                    'note'       => $note,
                    'created_by' => null,
                ]);
            } elseif (in_array($txStatus, ['deny', 'expire', 'cancel', 'failure'], true) && $payment->status === 'pending') {
                $payment->update(['status' => 'gagal']);
            }
        });
    }

    /** Tanya langsung ke Midtrans untuk pembayaran online yang masih pending (tidak bergantung pada webhook). */
    public function syncPending(Order $order): void
    {
        $pending = Payment::where('order_id', $order->id)
            ->where('method', 'midtrans')
            ->where('status', 'pending')
            ->whereNotNull('midtrans_order_id')
            ->get();

        if ($pending->isEmpty()) {
            return;
        }

        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;

        foreach ($pending as $payment) {
            try {
                $res = Transaction::status($payment->midtrans_order_id);
                $this->applyPayment($payment, $res->transaction_status ?? null, $res->fraud_status ?? null);
            } catch (Throwable $e) {
                // Transaksi belum dibuat di Midtrans / jaringan gagal: cukup dicatat, jangan membuat halaman error.
                Log::info('syncPending: ' . $payment->midtrans_order_id . ' - ' . $e->getMessage());
            }
        }
    }
}