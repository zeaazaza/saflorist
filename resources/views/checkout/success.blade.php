<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Berhasil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <div class="alert alert-success">
        <h4 class="alert-heading">Pesanan #{{ $order->id }} berhasil dibuat</h4>
        <p class="mb-0">Pesananmu sedang menunggu konfirmasi dan penetapan harga dari admin.</p>
    </div>

    <ul class="list-group mb-3">
        <li class="list-group-item">Metode: {{ $order->delivery_method === 'pickup' ? 'Ambil di toko' : 'Diantar' }}</li>
        <li class="list-group-item">Jadwal: {{ $order->scheduled_at }}</li>
        <li class="list-group-item">Alamat: {{ $order->address ?? '-' }}</li>
        <li class="list-group-item">Catatan: {{ $order->notes ?? '-' }}</li>
    </ul>

    <a href="{{ route('orders.show', $order) }}" class="btn btn-primary">Lihat Detail Pesanan</a>
</div>
</body>
</html>