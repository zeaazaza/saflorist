@extends('layouts.saflorist')
@section('title', 'Detail Pesanan')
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
@endphp
<div class="card-saf">
    <h3 class="mb-4">Detail Pesanan {{ $order->code }}</h3>

    <ul class="list-group mb-3">
        <li class="list-group-item">Status: {{ $statusLabel[$order->status] ?? $order->status }}</li>
        <li class="list-group-item">Jenis bunga: {{ $req->flower_type ?? '-' }}</li>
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
        <li class="list-group-item">Harga akhir:
            {{ $order->price_confirmed
                ? 'Rp '.number_format($order->total, 0, ',', '.')
                : 'Menunggu penetapan admin' }}
        </li>
        @isset($items)
            @foreach ($items as $item)
                <li class="list-group-item">{{ $item->name }} x{{ $item->qty }}</li>
            @endforeach
        @endisset
    </ul>

    @if ($req && $req->reference_image)
        <img src="{{ asset('storage/' . $req->reference_image) }}" alt="Gambar referensi"
             class="img-fluid mb-3" style="max-width: 300px;">
    @endif

    <a href="{{ route('history.index') }}" class="btn btn-outline-saf">Kembali</a>
</div>
@endsection