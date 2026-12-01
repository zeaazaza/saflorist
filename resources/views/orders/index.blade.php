<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1>Riwayat Pesanan</h1>

    <table class="table">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Bunga</th>
                <th>Status</th>
                <th>Jadwal</th>
                <th>Harga</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse ($orders as $order)
            <tr>
                <td>{{ $order->code }}</td>
                <td>{{ $order->customRequest->flower_type ?? '-' }}</td>
                <td>{{ $order->status }}</td>
                <td>{{ $order->schedule_at ?? '-' }}</td>
                <td>
                    {{ $order->price_confirmed
                        ? 'Rp '.number_format($order->total, 0, ',', '.')
                        : 'Menunggu admin' }}
                </td>
                <td>
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>