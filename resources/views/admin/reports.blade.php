@extends('layouts.admin')
@section('title', 'Laporan Penjualan')

@section('content')
@php use App\Services\OrderService; @endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 my-2 mb-4">
    <h1 class="h4 mb-0">Laporan Penjualan</h1>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.reports.pdf', request()->query()) }}" class="btn btn-outline-primary">Ekspor PDF</a>
        <a href="{{ route('admin.reports.excel', request()->query()) }}" class="btn btn-outline-primary">Ekspor Excel</a>
    </div>
</div>

<form method="GET" class="d-flex flex-wrap align-items-end gap-2 mb-4">
    <div>
        <label class="form-label mb-1">Dari Tanggal</label>
        <input type="date" name="from" value="{{ request('from') }}" class="form-control">
    </div>
    <div>
        <label class="form-label mb-1">Sampai Tanggal</label>
        <input type="date" name="to" value="{{ request('to') }}" class="form-control">
    </div>
    <button class="btn btn-secondary">Filter</button>
    @if (request()->hasAny(['from', 'to']))
        <a href="{{ route('admin.reports.index') }}" class="btn btn-link">Reset</a>
    @endif
</form>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card p-3">
            <small class="text-muted fw-bold">TOTAL TRANSAKSI</small>
            <div class="fs-4 fw-bold mt-1">{{ $totalOrders }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card p-3">
            <small class="text-muted fw-bold">TOTAL OMZET</small>
            <div class="fs-4 fw-bold mt-1">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card p-3">
            <small class="text-muted fw-bold">DANA MASUK</small>
            <div class="fs-4 fw-bold mt-1 text-success">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card p-3">
            <small class="text-muted fw-bold">SISA TAGIHAN (DP)</small>
            <div class="fs-4 fw-bold mt-1 text-danger">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Status</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Dibayar</th>
                    <th class="text-end">Sisa</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($orders as $ord)
                @php
                    [$stText] = OrderService::meta($ord->status);
                    $sisa = max(0, (int) $ord->total - (int) $ord->paid_amount);
                @endphp
                <tr>
                    <td class="fw-bold">{{ $ord->code }}</td>
                    <td>{{ $ord->created_at?->format('d M Y') }}</td>
                    <td>{{ $ord->user->name ?? '-' }}</td>
                    <td><span class="badge text-bg-secondary">{{ $stText }}</span></td>
                    <td class="text-end">Rp {{ number_format($ord->total, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($ord->paid_amount, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($sisa, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada transaksi pada rentang tanggal ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection