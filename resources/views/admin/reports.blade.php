@extends('layouts.admin')
@section('title', 'Laporan Penjualan')

@push('styles')
<style>
    /* warna status: lembut, searah palet pink-sage-emas; arti warna sama dengan status pesanan */
    .st-badge { display: inline-flex; align-items: center; gap: .4rem; padding: .32rem .75rem; border-radius: 999px;
        font-size: .76rem; font-weight: 700; line-height: 1; white-space: nowrap; border: 1px solid transparent; }
    .st-badge::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; opacity: .85; }
    .st-menunggu_konfirmasi { background: #fcf3d4; color: #7a5f1c; border-color: #f2e0a0; }   /* menunggu: emas */
    .st-dikonfirmasi        { background: #e2edf6; color: #2f5d86; border-color: #c6dbec; }   /* dikonfirmasi: biru lembut */
    .st-menunggu_pembayaran { background: #fde9d6; color: #94521a; border-color: #f4cfa9; }   /* tunggu bayar: peach */
    .st-dp_diterima         { background: #eef3cf; color: #5b6b30; border-color: #d9e3a3; }   /* DP masuk: hijau muda */
    .st-lunas               { background: #d9ecda; color: #2f6b3a; border-color: #b7d9ba; }   /* lunas: hijau */
    .st-diproses            { background: #ebe3f4; color: #5e4688; border-color: #d4c6e6; }   /* dikerjakan: ungu lembut */
    .st-siap                { background: #d8eef2; color: #1f6574; border-color: #b4dbe3; }   /* siap: tosca */
    .st-selesai             { background: #ece7e6; color: #5a3a3d; border-color: #dcd3d1; }   /* selesai: netral */
    .st-dibatalkan          { background: #f9dcdc; color: #9b2c3a; border-color: #efbcbc; }   /* batal: merah lembut */
</style>
@endpush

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
                    $stKey = OrderService::normalizeStatus($ord->status);
                    $sisa = max(0, (int) $ord->total - (int) $ord->paid_amount);
                @endphp
                <tr>
                    <td class="fw-bold">{{ $ord->code }}</td>
                    <td>{{ $ord->created_at?->format('d M Y') }}</td>
                    <td>{{ $ord->user->name ?? '-' }}</td>
                    <td><span class="st-badge st-{{ $stKey }}">{{ $stText }}</span></td>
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