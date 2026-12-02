@extends('layouts.saflorist')

@section('title', 'Detail Pesanan - Saflorist')
@section('heading', 'Detail Pesanan')

@section('content')
@php
    $req = $order->customRequest;
    $statusLabel = [
        'pending' => 'Menunggu',
        'waiting_confirmation' => 'Menunggu Konfirmasi',
        'confirmed' => 'Dikonfirmasi',
        'processing' => 'Diproses',
        'ready' => 'Siap',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];
    $statusBadge = [
        'pending' => 'bg-secondary',
        'waiting_confirmation' => 'bg-warning text-dark',
        'confirmed' => 'bg-info text-dark',
        'processing' => 'bg-primary',
        'ready' => 'bg-success',
        'completed' => 'bg-success',
        'cancelled' => 'bg-danger',
    ];
@endphp

<div class="row justify-content-center py-2">
    <div class="col-lg-8 col-md-10">
        <div class="card-saf p-4 p-md-5">

            {{-- Header Kode & Status --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4 border-bottom">
                <div>
                    <h3 class="mb-1">Detail Pesanan {{ $order->code }}</h3>
                    <p class="meta mb-0">Rincian informasi pesanan Anda</p>
                </div>
                <span class="badge {{ $statusBadge[$order->status] ?? 'bg-secondary' }} px-3 py-2 fs-6">
                    {{ $statusLabel[$order->status] ?? $order->status }}
                </span>
            </div>

            {{-- Daftar Item Paket (jika pesanan paket) --}}
            @if (isset($items) && count($items) > 0)
                <div class="mb-4">
                    <h6 class="fw-bold text-uppercase meta mb-2">Item Pesanan</h6>
                    <ul class="list-group">
                        @foreach ($items as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-4">
                                <span>{{ $item->name }}</span>
                                <span class="badge rounded-pill" style="background-color: var(--rose);">x{{ $item->qty }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Detail Buket Custom (hanya tampil jika pesanan custom) --}}
            @if ($req)
                <div class="mb-4">
                    <h6 class="fw-bold text-uppercase meta mb-2">Detail Buket Custom</h6>
                    <ul class="list-group">
                        <li class="list-group-item py-3 px-4"><strong>Jenis bunga:</strong> {{ $req->flower_type ?? '-' }}</li>
                        <li class="list-group-item py-3 px-4"><strong>Warna:</strong> {{ $req->color ?? '-' }}</li>
                        <li class="list-group-item py-3 px-4"><strong>Ukuran:</strong> {{ $req->size ?? '-' }}</li>
                        <li class="list-group-item py-3 px-4"><strong>Kertas:</strong> {{ $req->paper ?? '-' }}</li>
                        <li class="list-group-item py-3 px-4"><strong>Pita:</strong> {{ $req->ribbon ?? '-' }}</li>
                        <li class="list-group-item py-3 px-4"><strong>Tambahan:</strong> {{ $req->extras ? implode(', ', $req->extras) : '-' }}</li>
                    </ul>
                </div>
            @endif

            {{-- Informasi Pengambilan / Pengiriman & Harga --}}
            <div class="mb-4">
                <h6 class="fw-bold text-uppercase meta mb-2">Pengiriman & Pembayaran</h6>
                <ul class="list-group">
                    <li class="list-group-item py-3 px-4">
                        <strong>Metode:</strong> {{ $order->fulfillment === 'antar' ? 'Diantar' : 'Ambil di toko' }}
                    </li>
                    <li class="list-group-item py-3 px-4">
                        <strong>Jadwal:</strong> {{ $order->schedule_at ?? '-' }}
                    </li>
                    <li class="list-group-item py-3 px-4">
                        <strong>Alamat:</strong> {{ $order->address ?? '-' }}
                    </li>
                    <li class="list-group-item py-3 px-4">
                        <strong>Kartu ucapan:</strong> {{ $order->card_message ?? '-' }}
                    </li>
                    <li class="list-group-item py-3 px-4">
                        <strong>Catatan:</strong> {{ $order->notes ?? '-' }}
                    </li>
                    <li class="list-group-item py-3 px-4 d-flex justify-content-between align-items-center">
                        <strong>Harga akhir:</strong>
                        <span class="price fs-5">
                            {{ $order->price_confirmed
                                ? 'Rp ' . number_format($order->total, 0, ',', '.')
                                : 'Menunggu penetapan admin' }}
                        </span>
                    </li>
                </ul>
            </div>

            {{-- Gambar Referensi (jika ada) --}}
            @if ($req && $req->reference_image)
                <div class="mb-4">
                    <h6 class="fw-bold text-uppercase meta mb-2">Gambar Referensi</h6>
                    <img src="{{ asset('storage/' . $req->reference_image) }}" alt="Gambar referensi"
                         class="img-fluid rounded-3 border" style="max-width: 300px;">
                </div>
            @endif

            <div class="pt-2">
                <a href="{{ route('history.index') }}" class="btn btn-outline-saf">Kembali ke Riwayat Pesanan</a>
            </div>

        </div>
    </div>
</div>
@endsection