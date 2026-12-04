@extends('layouts.saflorist')

@section('title', 'Riwayat Pesanan - Saflorist')
@section('heading', 'Riwayat Pesanan')

@section('content')
@php
    use App\Services\OrderService;

    $toneStyle = [
        'warn' => 'background-color: #fff3cd; color: #856404;',
        'info' => 'background-color: #cfe2ff; color: #084298;',
        'ok'   => 'background-color: #d1e7dd; color: #0f5132;',
        'done' => 'background-color: #d1e7dd; color: #0f5132;',
        'bad'  => 'background-color: #f8d7da; color: #842029;',
    ];
    $fulfillmentLabel = [
        'ambil' => 'Ambil di toko',
        'antar' => 'Diantar',
    ];
@endphp

<div class="card-saf p-4 p-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="mb-1">Riwayat Pesanan</h3>
            <p class="meta mb-0">Daftar pesanan paket dan buket custom Anda</p>
        </div>
        <a href="{{ route('packages.index') }}" class="btn btn-saf px-3 py-2">+ Pesan Lagi</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 0.92rem;">
            <thead>
                <tr>
                    <th class="py-3">Kode</th>
                    <th class="py-3">Pesanan</th>
                    <th class="py-3">Metode</th>
                    <th class="py-3">Status</th>
                    <th class="py-3">Jadwal</th>
                    <th class="py-3">Harga</th>
                    <th class="py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($orders as $order)
                @php
                    [$statusText, $statusIcon, $statusTone] = OrderService::meta($order->status);
                @endphp
                <tr>
                    <td class="py-3 fw-bold text-nowrap">{{ $order->code }}</td>
                    <td class="py-3">
                        {{ $order->customRequest->flower_type ?? ($itemNames[$order->id] ?? '-') }}
                    </td>
                    <td class="py-3 text-nowrap">
                        {{ $fulfillmentLabel[$order->fulfillment] ?? '-' }}
                    </td>
                    <td class="py-3 text-nowrap">
                        <span
                            class="badge rounded-pill px-3 py-2 fw-semibold"
                            style="{{ $toneStyle[$statusTone] ?? 'background-color: #f1f3f5; color: #495057;' }}"
                        >
                            <i class="bi {{ $statusIcon }} me-1"></i>{{ $statusText }}
                        </span>
                    </td>
                    <td class="py-3 text-nowrap">
                        {{ $order->schedule_at ? $order->schedule_at->format('d M Y, H:i') : '-' }}
                    </td>
                    <td class="py-3 text-nowrap">
                        <span class="price">
                            {{ $order->price_confirmed
                                ? 'Rp ' . number_format($order->total, 0, ',', '.')
                                : 'Menunggu admin' }}
                        </span>
                    </td>
                    <td class="py-3 text-end text-nowrap">
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-saf px-3">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4 meta">Belum ada pesanan.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection