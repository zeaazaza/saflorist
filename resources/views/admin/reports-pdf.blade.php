<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan Saflorist</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        h2 { margin-bottom: 4px; color: #6b1d2b; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #fbe4e3; }
        .num { text-align: right; }
    </style>
</head>
<body>
    <h2>Laporan Penjualan Saflorist</h2>
    <div>Periode: {{ $from ?: 'Awal' }} s/d {{ $to ?: now()->format('Y-m-d') }}</div>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Status</th>
                <th class="num">Total</th>
                <th class="num">Dibayar</th>
                <th class="num">Sisa</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($orders as $ord)
            <tr>
                <td>{{ $ord->code }}</td>
                <td>{{ $ord->created_at?->format('d/m/Y') }}</td>
                <td>{{ $ord->user->name ?? '-' }}</td>
                <td>{{ \App\Services\OrderService::meta($ord->status)[0] }}</td>
                <td class="num">Rp {{ number_format($ord->total, 0, ',', '.') }}</td>
                <td class="num">Rp {{ number_format($ord->paid_amount, 0, ',', '.') }}</td>
                <td class="num">Rp {{ number_format(max(0, $ord->total - $ord->paid_amount), 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4">Total Keseluruhan</th>
                <th class="num">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</th>
                <th class="num">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</th>
                <th class="num">Rp {{ number_format(max(0, $totalOmzet - $totalMasuk), 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
</body>
</html>