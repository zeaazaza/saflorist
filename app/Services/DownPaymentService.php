<?php

namespace App\Services;

class DownPaymentService
{
    public const TYPE_DP   = 'dp';
    public const TYPE_FULL = 'lunas';

    // Nilai kolom orders.payment_status (maks 10 karakter). Samakan dengan tim.
    public const STATUS_UNPAID = 'belum';
    public const STATUS_DP     = 'dp';
    public const STATUS_PAID   = 'lunas';

    // Persentase DP. Ubah di sini kalau Saflorist mengganti aturannya.
    public const RATE = 0.5;

    /** Jumlah DP (dibulatkan ke atas ke rupiah penuh). */
    public function amount(int $total): int
    {
        return (int) ceil($total * self::RATE);
    }

    /** Sisa yang dibayar saat pelunasan, kalau awalnya bayar DP. */
    public function remaining(int $total): int
    {
        return $total - $this->amount($total);
    }

    /** Nominal yang ditagih sekarang, sesuai pilihan pelanggan: 'dp' atau 'lunas'. */
    public function amountDue(int $total, string $type): int
    {
        return $type === self::TYPE_FULL ? $total : $this->amount($total);
    }

    /** Sisa tagihan setelah pembayaran awal, sesuai pilihan: 'dp' atau 'lunas'. */
    public function balanceAfter(int $total, string $type): int
    {
        return $total - $this->amountDue($total, $type);
    }

    /** Sisa tagihan dari data pesanan: total dikurangi paid_amount (tidak pernah negatif). */
    public function balance(int $total, int $paid): int
    {
        return max(0, $total - $paid);
    }

    /** Status pembayaran dari total dan jumlah yang sudah dibayar: belum, dp, atau lunas. */
    public function statusFor(int $total, int $paid): string
    {
        if ($paid <= 0) {
            return self::STATUS_UNPAID;
        }

        return $paid >= $total ? self::STATUS_PAID : self::STATUS_DP;
    }
}