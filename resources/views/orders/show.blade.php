<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h3>Detail Pesanan #{{ $order->id }}</h3>

    <ul class="list-group mb-3">
        <li class="list-group-item">Status: {{ $order->status }}</li>
        <li class="list-group-item">Bunga: {{ $order->flower_type }}</li>
        <li class="list-group-item">Warna: {{ $order->color }}</li>
        <li class="list-group-item">Ukuran: {{ $order->size }}</li>
        <li class="list-group-item">Kertas: {{ $order->paper ?? '-' }}</li>
        <li class="list-group-item">Pita: {{ $order->ribbon ?? '-' }}</li>
        <li class="list-group-item">Tambahan: {{ $order->extras ?? '-' }}</li>
        <li class="list-group-item">Kartu ucapan: {{ $order->greeting_card ?? '-' }}</li>
        <li class="list-group-item">Metode: {{ $order->delivery_method === 'delivery' ? 'Antar' : 'Ambil di toko' }}</li>
        <li class="list-group-item">Jadwal: {{ $order->schedule_at ?? '-' }}</li>
        <li class="list-group-item">Alamat: {{ $order->address ?? '-' }}</li>
        <li class="list-group-item">Catatan: {{ $order->notes ?? '-' }}</li>
        <li class="list-group-item">Harga final: {{ $order->final_price ? 'Rp'.number_format($order->final_price, 0, ',', '.') : 'Menunggu penetapan admin' }}</li>
    </ul>

    @if ($order->reference_image)
        <img src="{{ asset('storage/'.$order->reference_image) }}" class="img-fluid rounded mb-3" style="max-height:250px" alt="Referensi">
    @endif

    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Kembali</a>
</body>
</html>