@extends('layouts.saflorist')
@section('title', 'Riwayat Pesanan')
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
@endphp
<div class="card-saf">
    <h3 class="mb-4">Riwayat Pesanan</h3>

    <div class="table-responsive">
        <table class="table align-middle">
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
                    <td>{{ $statusLabel[$order->status] ?? $order->status }}</td>
                    <td>{{ $order->schedule_at ?? '-' }}</td>
                    <td>
                        {{ $order->price_confirmed
                            ? 'Rp '.number_format($order->total, 0, ',', '.')
                            : 'Menunggu admin' }}
                    </td>
                    <td>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-saf">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada pesanan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection