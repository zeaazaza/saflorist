@extends('layouts.customer')

@section('title', 'Pesanan Berhasil - Saflorist')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7 col-md-9">
        <div class="card-saflorist p-4 p-md-5">

            <div class="text-center mb-4">
                <i class="fa-solid fa-circle-check text-pink" style="font-size: 3rem;"></i>
                <h2 class="mt-3 mb-2">Pesanan #{{ $order->id }} berhasil dibuat</h2>
                <p class="text-muted mb-0">
                    Pesananmu sedang menunggu konfirmasi dan penetapan harga dari admin.
                </p>
            </div>

            <ul class="list-group list-group-flush mb-4">
                <li class="list-group-item d-flex justify-content-between">
                    <span class="text-muted">Metode</span>
                    <span class="fw-bold text-green">{{ $order->delivery_method === 'pickup' ? 'Ambil di toko' : 'Diantar' }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span class="text-muted">Jadwal</span>
                    <span class="fw-bold text-green">{{ $order->scheduled_at }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span class="text-muted">Alamat</span>
                    <span class="fw-bold text-green text-end">{{ $order->address ?? '-' }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span class="text-muted">Catatan</span>
                    <span class="fw-bold text-green text-end">{{ $order->notes ?? '-' }}</span>
                </li>
            </ul>

            <a href="{{ route('orders.show', $order) }}" class="btn btn-pay w-100">
                Lihat Detail Pesanan <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>

        </div>
    </div>
</div>
@endsection