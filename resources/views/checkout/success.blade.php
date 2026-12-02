@extends('layouts.saflorist')
@section('title', 'Pesanan Berhasil')
@section('content')
<div class="card-saf">
    <div class="alert alert-success">
        <h4 class="alert-heading">Pesanan {{ $order->code }} berhasil dibuat</h4>
        <p class="mb-0">
            {{ $order->price_confirmed ? 'Pesananmu menunggu konfirmasi admin.' : 'Pesananmu menunggu konfirmasi dan penetapan harga dari admin.' }}
        </p>
    </div>

    <ul class="list-group mb-3">
        <li class="list-group-item">Metode: {{ $order->fulfillment === 'ambil' ? 'Ambil di toko' : 'Diantar' }}</li>
        <li class="list-group-item">Jadwal: {{ $order->schedule_at }}</li>
        <li class="list-group-item">Alamat: {{ $order->address ?? '-' }}</li>
        <li class="list-group-item">Catatan: {{ $order->notes ?? '-' }}</li>
    </ul>

    <a href="{{ route('orders.show', $order) }}" class="btn btn-saf">Lihat Detail Pesanan</a>
</div>
@endsection