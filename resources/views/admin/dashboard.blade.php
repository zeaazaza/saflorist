@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
{{-- Transisi tirai bunga setelah login (hanya jalan sekali setelah login) --}}
<link rel="stylesheet" href="{{ asset('css/flower-curtain.css') }}">
<script src="{{ asset('js/flower-curtain.js') }}"></script>

<style>
    .dash-hero { background: linear-gradient(120deg, var(--sf-pink-soft), #fff); border-radius: 24px; padding: 28px 32px; position: relative; overflow: hidden; }
    .dash-hero::after { content: ""; position: absolute; right: -40px; top: -50px; width: 230px; height: 230px; border-radius: 50%; background: var(--sf-pink-mid); opacity: .5; }
    .dash-hero h1 { font-size: clamp(1.5rem, 3vw, 2.1rem); }
    .stat { border-radius: 22px; padding: 22px; position: relative; overflow: hidden; height: 100%; }
    .stat::after { content: ""; position: absolute; right: -18px; bottom: -18px; width: 90px; height: 90px; border-radius: 28px; transform: rotate(25deg); background: rgba(255,255,255,.35); }
    .stat > i { position: absolute; right: 18px; top: 16px; font-size: 1.4rem; opacity: .55; }
    .stat .lbl { font-size: .85rem; font-weight: 700; opacity: .85; }
    .stat .num { font-family: var(--sf-font-heading); font-size: 2.8rem; font-weight: 700; line-height: 1.1; }
    .s-green { background: var(--sf-green-soft); color: var(--sf-green); }
    .s-gold  { background: var(--sf-gold-soft); color: #7a5c1f; }
    .s-pink  { background: var(--sf-pink-mid); color: #8d2f40; }
    .s-dark  { background: var(--sf-green); color: #fff; }
    .s-dark::after { background: rgba(255,255,255,.08); }
    .rs, .mv { padding: 14px 20px; border-bottom: 1px solid var(--sf-border); }
    .rs:last-child, .mv:last-child { border-bottom: 0; }
    .bar { height: 8px; border-radius: 99px; background: var(--sf-pink-soft); overflow: hidden; }
    .bar span { display: block; height: 100%; border-radius: 99px; background: var(--sf-pink); }
    .mv { display: flex; align-items: center; gap: 14px; }
    .ic { width: 40px; height: 40px; border-radius: 14px; display: grid; place-items: center; flex: none; }
    .ic-masuk { background: var(--sf-green-soft); color: var(--sf-green); }
    .ic-keluar { background: var(--sf-pink-soft); color: var(--sf-pink-dark); }
    .ic-dibuang { background: #f3dede; color: #a33; }
    .quick a { display: flex; align-items: center; gap: 12px; padding: 14px 16px; border-radius: 16px; background: var(--sf-bg); color: var(--sf-text); text-decoration: none; font-weight: 700; transition: .2s; }
    .quick a:hover { background: var(--sf-pink-soft); transform: translateY(-2px); color: var(--sf-text); }
    .quick i { color: var(--sf-pink); font-size: 1.2rem; }
</style>

@php
    $jam   = now()->hour;
    $salam = $jam < 11 ? 'pagi' : ($jam < 15 ? 'siang' : ($jam < 18 ? 'sore' : 'malam'));
    $perluRestok = $lowCount + $emptyCount;
    $icon = ['masuk' => 'bi-arrow-down-circle', 'keluar' => 'bi-arrow-up-circle', 'dibuang' => 'bi-trash3'];
@endphp

<div class="dash-hero mb-4">
    <div class="position-relative" style="z-index: 1">
        <div class="small text-muted mb-1">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</div>
        <h1 class="mb-2">Selamat {{ $salam }}, {{ auth()->user()->name ?? 'Admin' }}</h1>
        <p class="text-muted mb-3">{{ $perluRestok > 0 ? "Ada {$perluRestok} bahan yang perlu direstok." : 'Semua stok bahan aman hari ini.' }}</p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.stock.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Catat mutasi</a>
            <a href="{{ route('admin.materials.create') }}" class="btn btn-outline-primary">Tambah bahan</a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="stat s-green"><i class="bi bi-flower1"></i>
        <div class="lbl">Total bahan</div><div class="num">{{ $totalMaterials }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="stat s-gold"><i class="bi bi-exclamation-triangle"></i>
        <div class="lbl">Stok menipis</div><div class="num">{{ $lowCount }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="stat s-pink"><i class="bi bi-x-circle"></i>
        <div class="lbl">Stok habis</div><div class="num">{{ $emptyCount }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="stat s-dark"><i class="bi bi-activity"></i>
        <div class="lbl mb-1">7 hari terakhir</div>
        <div class="d-flex gap-4">
            <div><div class="num fs-2">{{ array_sum($masuk) }}</div><small>masuk</small></div>
            <div><div class="num fs-2">{{ array_sum($keluar) }}</div><small>keluar</small></div>
        </div></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Pergerakan stok 7 hari terakhir</span>
                <a href="{{ route('admin.stock.index') }}" class="small">Lihat riwayat</a>
            </div>
            <div class="card-body"><canvas id="stockChart" height="120"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">Perlu restok</div>
            @forelse ($needRestock as $m)
                @php $pct = min(100, (int) round($m->stock / max($m->min_stock, 1) * 100)); @endphp
                <div class="rs">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>{{ $m->name }}</strong>
                        @if ($m->stock <= 0)
                            <span class="badge text-bg-danger">Habis</span>
                        @else
                            <span class="badge text-bg-warning">Menipis</span>
                        @endif
                    </div>
                    <div class="bar mb-1"><span style="width: {{ $pct }}%"></span></div>
                    <small class="text-muted">{{ $m->stock }} dari minimum {{ $m->min_stock }} {{ $m->unit }}</small>
                </div>
            @empty
                <div class="p-4 text-center text-muted">
                    <i class="bi bi-check2-circle fs-2 d-block mb-1" style="color: var(--sf-sage-dark)"></i>Semua stok aman.
                </div>
            @endforelse
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Mutasi terbaru</span>
                <a href="{{ route('admin.stock.index') }}" class="small">Lihat semua</a>
            </div>
            @forelse ($recent as $mv)
                <div class="mv">
                    <span class="ic ic-{{ $mv->type }}"><i class="bi {{ $icon[$mv->type] ?? 'bi-dot' }}"></i></span>
                    <div class="flex-grow-1">
                        <div class="fw-bold">{{ $mv->material->name ?? '-' }}</div>
                        <small class="text-muted">{{ ucfirst($mv->type) }} · {{ $mv->created_at->locale('id')->diffForHumans() }}</small>
                    </div>
                    <div class="fw-bold" style="color: {{ $mv->type === 'masuk' ? 'var(--sf-green)' : 'var(--sf-pink-dark)' }}">
                        {{ $mv->type === 'masuk' ? '+' : '-' }}{{ $mv->qty }}
                    </div>
                </div>
            @empty
                <div class="p-4 text-center text-muted">Belum ada mutasi.</div>
            @endforelse
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">Aksi cepat</div>
            <div class="card-body quick d-grid gap-2" style="grid-template-columns: 1fr 1fr">
                <a href="{{ route('admin.materials.create') }}"><i class="bi bi-plus-circle"></i> Tambah bahan</a>
                <a href="{{ route('admin.stock.create') }}"><i class="bi bi-arrow-left-right"></i> Catat mutasi</a>
                <a href="{{ route('admin.materials.export') }}"><i class="bi bi-file-earmark-excel"></i> Ekspor Excel</a>
                <a href="{{ route('admin.materials.export-pdf') }}"><i class="bi bi-file-earmark-pdf"></i> Ekspor PDF</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    Chart.defaults.font.family = "'Lato', sans-serif";
    new Chart(document.getElementById('stockChart'), {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [
                { label: 'Masuk', data: @json($masuk), backgroundColor: '#2C4C3B', borderRadius: 8, barPercentage: .6 },
                { label: 'Keluar / dibuang', data: @json($keluar), backgroundColor: '#D36B7A', borderRadius: 8, barPercentage: .6 },
            ],
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f4e6e9' } },
            },
        },
    });
</script>
@endsection