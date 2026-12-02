<?php
namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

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

    public const STAGES = ['Dipesan', 'Dikonfirmasi', 'Dibayar', 'Diproses', 'Siap', 'Selesai'];
    private const STAGE_OF = [
        'menunggu_konfirmasi' => 0, 'dikonfirmasi' => 1, 'menunggu_pembayaran' => 1,
        'dp_diterima' => 2, 'lunas' => 2, 'diproses' => 3, 'siap' => 4, 'selesai' => 5,
    ];

    public static function meta(string $s): array { return self::STATUS[$s] ?? [$s, 'bi-dot', 'info']; }
    public static function stage(string $s): int { return self::STAGE_OF[$s] ?? 0; }

    // shortcut: hitung urut per hari, aman karena dipanggil di dalam transaksi; ganti ke tabel sequence jika traffic tinggi.
    public static function makeCode(): string
    {
        $p = 'FLR-' . now()->format('Ymd') . '-';
        $n = Order::where('code', 'like', $p . '%')->lockForUpdate()->count() + 1;
        return $p . str_pad($n, 3, '0', STR_PAD_LEFT);
    }

    public function changeStatus(Order $o, string $status, ?string $note = null): void
    {
        DB::transaction(function () use ($o, $status, $note) {
            $o->update(['status' => $status]);
           $o->logs()->create(['status' => $status, 'note' => $note, 'created_by' => Auth::id()]);
            // Hook Anggota 4: kurangi stok otomatis saat $status === 'diproses'.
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
        return 'https://wa.me/6287822707628' . self::phone($number) . '?text=' . rawurlencode($text);
    }

    // Link WhatsApp ke CS toko (dipakai tombol headset di layouts/shop)
    public static function csLink(): string
    {
        $no = DB::table('settings')->where('key', 'wa_number')->value('value');

        return 'https://wa.me/' . self::phone((string) $no)
            . '?text=' . rawurlencode('Halo Saflorist, saya ingin bertanya.');
    }
    // Pelanggan -> toko
    public static function waToStore(Order $o): string
    {
        $no = DB::table('settings')->where('key', 'wa_number')->value('value');
        return self::wa((string) $no, "Halo, saya ingin menanyakan pesanan {$o->code} (" . self::meta($o->status)[0] . ").");
    }

    // Admin -> pelanggan
    public static function waToCustomer(Order $o): string
    {
        $t = "Halo {$o->user->name}, pesanan {$o->code} saat ini: " . self::meta($o->status)[0]
           . ". Total Rp" . number_format($o->total, 0, ',', '.') . '.';
        if ($o->substitute_status === 'menunggu') {
            $t .= " Kami mengusulkan bunga pengganti: {$o->substitute_note}. Apakah setuju?";
        }
        return self::wa((string) $o->user->phone, $t);
    }
}
