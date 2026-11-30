<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Mutasi Stok</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #333; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .sub { color: #888; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f6ecd9; text-align: left; padding: 6px 7px; border: 1px solid #e3d6bd; }
        td { padding: 5px 7px; border: 1px solid #e3d6bd; }
        .r { text-align: right; }
        .masuk { color: #1a7f4b; }
        .keluar { color: #c0577f; }
        .dibuang { color: #c53030; }
    </style>
</head>
<body>
    <h1>SAFLORIST - Laporan Mutasi Stok</h1>
    <div class="sub">Dicetak: {{ now()->format('d M Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Waktu</th>
                <th>Bahan</th>
                <th>Jenis</th>
                <th class="r">Jumlah</th>
                <th>Catatan</th>
                <th>Dicatat oleh</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($movements as $i => $mv)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $mv->created_at->format('d M Y H:i') }}</td>
                <td>{{ $mv->material->name ?? '-' }}</td>
                <td class="{{ $mv->type }}">{{ ucfirst($mv->type) }}</td>
                <td class="r">{{ $mv->type === 'masuk' ? '+' : '-' }}{{ $mv->qty }} {{ $mv->material->unit ?? '' }}</td>
                <td>{{ $mv->note ?? '-' }}</td>
                <td>{{ $mv->user->name ?? 'Sistem' }}</td>
            </tr>
        @empty
            <tr><td colspan="7">Belum ada mutasi stok.</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>