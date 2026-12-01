<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1>Detail Pesanan {{ $order->code }}</h1>

    @php $req = $order->customRequest; @endphp

    <ul class="list-group mb-3">
        <li class="list-group-item">Status: {{ $order->status }}</li>
        <li class="list-group-item">Bunga: {{ $req->flower_type ?? '-' }}</li>
        <li class="list-group-item">Warna: {{ $req->color ?? '-' }}</li>
        <li class="list-group-item">Ukuran: {{ $req->size ?? '-' }}</li>
        <li class="list-group-item">Kertas: {{ $req->paper ?? '-' }}</li>
        <li class="list-group-item">Pita: {{ $req->ribbon ?? '-' }}</li>
        <li class="list-group-item">Tambahan: {{ $req && $req->extras ? implode(', ', $req->extras) : '-' }}</li>
        <li class="list-group-item">Kartu ucapan: {{ $order->card_message ?? '-' }}</li>
        <li class="list-group-item">Metode: {{ $order->fulfillment === 'antar' ? 'Diantar' : 'Ambil di toko' }}</li>
        <li class="list-group-item">Jadwal: {{ $order->schedule_at ?? '-' }}</li>
        <li class="list-group-item">Alamat: {{ $order->address ?? '-' }}</li>
        <li class="list-group-item">Catatan: {{ $order->notes ?? '-' }}</li>
        <li class="list-group-item">Harga final:
            {{ $order->price_confirmed
                ? 'Rp '.number_format($order->total, 0, ',', '.')
                : 'Menunggu penetapan admin' }}
        </li>
    </ul>

    @if ($req && $req->reference_image)
        <img src="{{ asset('storage/' . $req->reference_image) }}" alt="Referensi"
             class="img-fluid mb-3" style="max-width: 300px;">
    @endif

    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Kembali</a>
</div>
</body>
</html>