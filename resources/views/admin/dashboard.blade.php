@extends('layouts.admin')
@section('title', 'Beranda')

@section('content')
<link rel="stylesheet" href="{{ asset('css/flower-curtain.css') }}">
<script src="{{ asset('js/flower-curtain.js') }}"></script>

<style>
    .hero { position: relative; overflow: hidden; border-radius: 32px; padding: 34px 38px; border: 2px solid #fff;
            background: linear-gradient(120deg, #fff 0%, #fde8e8 55%, #fcf3d4 100%); box-shadow: 0 14px 36px rgba(178,74,92,.14); }
    .hero::before { content: ""; position: absolute; right: -60px; top: -70px; width: 280px; height: 280px; border-radius: 50%;
                    background: radial-gradient(circle at 35% 35%, #f7c6cd, rgba(247,198,205,.1) 70%); }
    .hero::after { content: ""; position: absolute; right: 170px; bottom: -100px; width: 220px; height: 220px; border-radius: 50%;
                   background: radial-gradient(circle at 40% 40%, rgba(141,155,92,.35), rgba(141,155,92,0) 70%); }
    .hero .fl { position: absolute; color: var(--sf-pink); opacity: .28; pointer-events: none; }
    .hero-inner { position: relative; z-index: 1; }
    .hero-eyebrow { font-size: .75rem; letter-spacing: .22em; text-transform: uppercase; font-weight: 700; color: var(--sf-green); }
    .hero h1 { font-size: clamp(1.9rem, 3.6vw, 2.8rem); margin: 6px 0 8px; }
    .hero h1 span { color: var(--sf-pink); }
    .pill { display: inline-flex; align-items: center; gap: 8px; padding: 7px 16px; border-radius: 999px; font-weight: 700; font-size: .85rem; }
    .pill-ok { background: var(--sf-green-soft); color: #46541f; }
    .pill-warn { background: var(--sf-gold-soft); color: var(--sf-gold-dark); }

    .stat { border-radius: 26px; padding: 22px 24px; position: relative; overflow: hidden; height: 100%; border: 2px solid rgba(255,255,255,.9); box-shadow: 0 12px 28px rgba(178,74,92,.12); }
    .stat > i.ico { position: absolute; right: 20px; top: 18px; font-size: 1.5rem; opacity: .5; }
    .stat .lbl { font-size: .72rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; opacity: .85; }
    .stat .num { font-family: var(--sf-font-heading); font-size: 2.3rem; font-weight: 700; line-height: 1.15; }
    .stat small { opacity: .9; }
    .stat .trk { height: 8px; border-radius: 99px; background: rgba(255,255,255,.8); overflow: hidden; margin: 8px 0 6px; }
    .stat .trk span { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg, #8d9b5c, #c3cf8f); }
    .stat .tri { display: flex; gap: 20px; }
    .stat .tri .num { font-size: 1.8rem; }

    .tri-card .card-body, .tri-card .scroll { height: 300px; }
    .tri-card .scroll { overflow-y: auto; }

    .rs, .mv { padding: 14px 22px; border-bottom: 1px solid var(--sf-border); }
    .rs:last-child, .mv:last-child { border-bottom: 0; }
    .bar { height: 8px; border-radius: 99px; background: var(--sf-pink-soft); overflow: hidden; }
    .bar span { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg, #de8294, #b24a5c); }
    .mv { display: flex; align-items: center; gap: 14px; }
    .ic { width: 42px; height: 42px; border-radius: 50%; display: grid; place-items: center; flex: none; }
    .ic-masuk { background: var(--sf-green-soft); color: var(--sf-green); }
    .ic-keluar { background: var(--sf-pink-soft); color: var(--sf-pink-dark); }
    .ic-dibuang { background: var(--sf-gold-soft); color: var(--sf-gold-dark); }
    .empty { height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px; text-align: center; color: var(--sf-muted); }
    .empty i { font-size: 2.2rem; display: block; margin-bottom: 6px; color: var(--sf-pink-mid); }
</style>

@php
    $jam   = now()->hour;
    $salam = $jam < 11 ? 'Pagi' : ($jam < 15 ? 'Siang' : ($jam < 18 ? 'Sore' : 'Malam'));
    $perluRestok = $lowCount + $emptyCount;
    $aman = max(0, $totalMaterials - $perluRestok);
    $persenAman = $totalMaterials > 0 ? (int) round($aman / $totalMaterials * 100) : 0;
    $icon = ['masuk' => 'bi-arrow-down-circle', 'keluar' => 'bi-arrow-up-circle', 'dibuang' => 'bi-trash3'];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3 px-1">
    <div>
        <h1 class="h3 mb-1">Beranda</h1>
    </div>
</div>

<div class="hero mb-4">
    <i class="bi bi-flower1 fl" style="right: 70px; top: 24px; font-size: 5.5rem; transform: rotate(14deg)"></i>
    <i class="bi bi-flower3 fl" style="right: 210px; bottom: 18px; font-size: 3rem; color: var(--sf-green); transform: rotate(-12deg)"></i>
    <i class="bi bi-flower2 fl" style="right: 24px; bottom: 28px; font-size: 2.4rem; transform: rotate(30deg)"></i>
    <div class="hero-inner">
        <div class="hero-eyebrow">Selamat {{ $salam }} &middot; {{ now()->locale('id')->translatedFormat('l, d F Y') }}</div>
        <h1>Selamat Datang, <span>{{ auth()->user()->name ?? 'Admin' }}</span></h1>
        <div class="d-flex flex-wrap gap-2">
            @if ($newOrdersCount > 0)
                <span class="pill pill-warn"><i class="bi bi-bag-heart"></i> {{ $newOrdersCount }} pesanan baru menunggu konfirmasi</span>
            @endif
            @if ($perluRestok > 0)
                <span class="pill pill-warn"><i class="bi bi-exclamation-circle"></i> Ada {{ $perluRestok }} bahan perlu direstok</span>
            @else
                <span class="pill pill-ok"><i class="bi bi-check2-circle"></i> Semua stok bahan aman hari ini</span>
            @endif
        </div>
    </div>
</div>

{{-- Statistik Penjualan & Pesanan --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat s-green"><i class="bi bi-cash-stack ico"></i>
            <div class="lbl">Pendapatan Hari Ini</div>
            <div class="num" style="font-size: 1.75rem;">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
            <small>Pembayaran masuk hari ini</small>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat s-gold"><i class="bi bi-graph-up-arrow ico"></i>
            <div class="lbl">Pendapatan Bulan Ini</div>
            <div class="num" style="font-size: 1.75rem;">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</div>
            <small>{{ now()->locale('id')->translatedFormat('F Y') }}</small>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat s-pink"><i class="bi bi-bell ico"></i>
            <div class="lbl">Pesanan Baru</div>
            <div class="num">{{ $newOrdersCount }}</div>
            <small>Menunggu konfirmasi admin</small>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat s-dark"><i class="bi bi-calendar-check ico"></i>
            <div class="lbl">Jadwal Hari Ini</div>
            <div class="num">{{ $todaySchedules->count() }}</div>
            <small>Pesanan ambil / antar hari ini</small>
        </div>
    </div>
</div>

{{-- Statistik Stok --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat s-green"><i class="bi bi-flower1 ico"></i>
            <div class="lbl">Total Bahan</div>
            <div class="num">{{ $totalMaterials }}</div>
            <div class="trk"><span style="width: {{ $persenAman }}%"></span></div>
            <small>{{ $totalMaterials > 0 ? "{$aman} bahan aman ({$persenAman}%)" : 'Belum ada bahan' }}</small>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat s-gold"><i class="bi bi-exclamation-triangle ico"></i>
            <div class="lbl">Stok Menipis</div>
            <div class="num">{{ $lowCount }}</div>
            <small>Perlu segera dipantau</small>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat s-pink"><i class="bi bi-x-circle ico"></i>
            <div class="lbl">Stok Habis</div>
            <div class="num">{{ $emptyCount }}</div>
            <small>Perlu direstok</small>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat s-dark"><i class="bi bi-activity ico"></i>
            <div class="lbl mb-1">7 Hari Terakhir</div>
            <div class="tri">
                <div><div class="num">{{ array_sum($masuk) }}</div><small>masuk</small></div>
                <div><div class="num">{{ array_sum($keluar) }}</div><small>keluar</small></div>
                <div><div class="num">{{ array_sum($dibuang) }}</div><small>dibuang</small></div>
            </div>
        </div>
    </div>
</div>

{{-- Baris Analisis Penjualan, Status Pesanan & Jadwal Hari Ini --}}
<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="card h-100 tri-card">
            <div class="card-header">Produk & Paket Terlaris</div>
            <div class="scroll">
                @php $maxQty = max(1, (int) $topProducts->max('total_qty')); @endphp
                @forelse ($topProducts as $item)
                    @php $pct = min(100, (int) round($item->total_qty / $maxQty * 100)); @endphp
                    <div class="rs">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong>{{ $item->name }}</strong>
                            <span class="badge text-bg-success">{{ $item->total_qty }} terjual</span>
                        </div>
                        <div class="bar mb-1"><span style="width: {{ $pct }}%"></span></div>
                        <small class="text-muted">Omzet Rp {{ number_format($item->total_sales, 0, ',', '.') }}</small>
                    </div>
                @empty
                    <div class="empty"><i class="bi bi-bag-heart"></i>Belum ada data penjualan.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100 tri-card">
            <div class="card-header">Pesanan per Status</div>
            <div class="scroll">
                @foreach ($statusSummary as $st)
                    <div class="rs d-flex justify-content-between align-items-center">
                        <span>{{ $st['label'] }}</span>
                        <span class="badge text-bg-secondary">{{ $st['count'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100 tri-card">
            <div class="card-header">Jadwal Ambil / Antar Hari Ini</div>
            <div class="scroll">
                @forelse ($todaySchedules as $ord)
                    <div class="mv">
                        <span class="ic ic-masuk"><i class="bi bi-clock"></i></span>
                        <div class="flex-grow-1">
                            <div class="fw-bold">{{ $ord->code }} &middot; {{ $ord->user->name ?? 'Pelanggan' }}</div>
                            <small class="text-muted">{{ ucfirst($ord->fulfillment) }} &middot; {{ $ord->schedule_at?->format('H:i') }} WIB</small>
                        </div>
                    </div>
                @empty
                    <div class="empty"><i class="bi bi-calendar2-check"></i>Tidak ada jadwal hari ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Tiga kartu stok sejajar --}}
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card h-100 tri-card">
            <div class="card-header">Pergerakan Stok 7 Hari Terakhir</div>
            <div class="card-body">
                <div style="position: relative; height: 100%"><canvas id="stockChart"></canvas></div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100 tri-card">
            <div class="card-header">Perlu restok</div>
            <div class="scroll">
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
                    <div class="empty"><i class="bi bi-check2-circle" style="color: var(--sf-sage-dark)"></i>Semua stok aman.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100 tri-card">
            <div class="card-header">Mutasi terbaru</div>
            <div class="scroll">
                @forelse ($recent as $mv)
                    <div class="mv">
                        <span class="ic ic-{{ $mv->type }}"><i class="bi {{ $icon[$mv->type] ?? 'bi-dot' }}"></i></span>
                        <div class="flex-grow-1">
                            <div class="fw-bold">{{ $mv->material->name ?? '-' }}</div>
                            <small class="text-muted">{{ ucfirst($mv->type) }} &middot; {{ $mv->created_at->locale('id')->diffForHumans() }}</small>
                        </div>
                        <div class="fw-bold" style="color: {{ $mv->type === 'masuk' ? 'var(--sf-green)' : 'var(--sf-pink-dark)' }}">
                            {{ $mv->type === 'masuk' ? '+' : '-' }}{{ $mv->qty }}
                        </div>
                    </div>
                @empty
                    <div class="empty"><i class="bi bi-flower2"></i>Belum ada mutasi.</div>
                @endforelse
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
                { label: 'Masuk',   data: @json($masuk),   backgroundColor: '#8d9b5c', borderRadius: 8, barPercentage: .75 },
                { label: 'Keluar',  data: @json($keluar),  backgroundColor: '#b24a5c', borderRadius: 8, barPercentage: .75 },
                { label: 'Dibuang', data: @json($dibuang), backgroundColor: '#e8cd7e', borderRadius: 8, barPercentage: .75 },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8 } } },
            scales: {
                x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkip: true } },
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f6dcdc' } },
            },
        },
    });
</script>
@endsection