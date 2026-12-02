@extends('layouts.saflorist')

@section('title', 'Riwayat Pesanan - Saflorist')
@section('heading', 'Riwayat Pesanan')

@section('content')
@php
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

<div class="card-saf p-4 p-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="mb-1">Riwayat Pesanan</h3>
            <p class="meta mb-0">Daftar pesanan paket dan buket custom Anda</p>
        </div>
        <a href="{{ route('packages.index') }}" class="btn btn-saf btn-sm">+ Pesan Lagi</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="py-3">Kode</th>
                    <th class="py-3">Bunga</th>
                    <th class="py-3">Status</th>
                    <th class="py-3">Jadwal</th>
                    <th class="py-3">Harga</th>
                    <th class="py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td class="py-3 fw-bold">{{ $order->code }}</td>
                    <td class="py-3">{{ $order->customRequest->flower_type ?? '-' }}</td>
                    <td class="py-3">
                        <span class="badge {{ $statusBadge[$order->status] ?? 'bg-secondary' }} px-2 py-1">
                            {{ $statusLabel[$order->status] ?? $order->status }}
                        </span>
                    </td>
                    <td class="py-3">{{ $order->schedule_at ?? '-' }}</td>
                    <td class="py-3">
                        <span class="price">
                            {{ $order->price_confirmed
                                ? 'Rp ' . number_format($order->total, 0, ',', '.')
                                : 'Menunggu admin' }}
                        </span>
                    </td>
                    <td class="py-3 text-end">
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-saf">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-4 meta">Belum ada pesanan.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection