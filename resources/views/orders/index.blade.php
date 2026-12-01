@extends('layouts.customer')
@section('title', 'Riwayat Pesanan')
@section('content')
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
                    <td>{{ $order->status }}</td>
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