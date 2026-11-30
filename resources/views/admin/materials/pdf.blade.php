<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Stok Bahan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .sub { color: #888; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f6ecd9; text-align: left; padding: 7px 8px; border: 1px solid #e3d6bd; }
        td { padding: 6px 8px; border: 1px solid #e3d6bd; }
        .r { text-align: right; }
        .aman { color: #1a7f4b; }
        .menipis { color: #b7791f; }
        .habis { color: #c53030; font-weight: bold; }
    </style>
</head>
<body>
    <h1>SAFLORIST - Laporan Stok Bahan</h1>
    <div class="sub">Dicetak: {{ now()->format('d M Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Bahan</th>
                <th class="r">Stok</th>
                <th class="r">Minimum</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($materials as $i => $m)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $m->name }}</td>
                <td class="r">{{ $m->stock }} {{ $m->unit }}</td>
                <td class="r">{{ $m->min_stock }} {{ $m->unit }}</td>
                <td>
                    @if ($m->stock <= 0)
                        <span class="habis">Habis</span>
                    @elseif ($m->isLow())
                        <span class="menipis">Menipis</span>
                    @else
                        <span class="aman">Aman</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Belum ada data bahan.</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>