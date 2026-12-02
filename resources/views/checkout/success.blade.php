@extends('layouts.saflorist')

@section('title', 'Pesanan Berhasil - Saflorist')
@section('heading', 'Pesanan Berhasil')

@section('content')
<div class="row justify-content-center py-2">
    <div class="col-lg-8 col-md-10">
        <div class="card-saf p-4 p-md-5">

            <div class="alert alert-success p-4 mb-4">
                <h4 class="alert-heading mb-2">Pesanan {{ $order->code }} berhasil dibuat</h4>
                <p class="mb-0">
                    {{ $order->price_confirmed ? 'Pesananmu menunggu konfirmasi admin.' : 'Pesananmu menunggu konfirmasi dan penetapan harga dari admin.' }}
                </p>
            </div>

            <ul class="list-group mb-4">
                <li class="list-group-item py-3 px-4">
                    <strong>Metode:</strong> {{ $order->fulfillment === 'ambil' ? 'Ambil di toko' : 'Diantar' }}
                </li>
                <li class="list-group-item py-3 px-4">
                    <strong>Jadwal:</strong> {{ $order->schedule_at }}
                </li>
                <li class="list-group-item py-3 px-4">
                    <strong>Alamat:</strong> {{ $order->address ?? '-' }}
                </li>
                <li class="list-group-item py-3 px-4">
                    <strong>Catatan:</strong> {{ $order->notes ?? '-' }}
                </li>
            </ul>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('orders.show', $order) }}" class="btn btn-saf">Lihat Detail Pesanan</a>
                <a href="{{ route('packages.index') }}" class="btn btn-outline-saf">Kembali ke Katalog</a>
            </div>

        </div>
    </div>
</div>
@endsection