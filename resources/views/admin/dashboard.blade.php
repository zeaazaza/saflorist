@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h1 class="h4 mb-3">Dashboard</h1>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card h-100"><div class="card-body">
            <div class="text-muted small">Total bahan</div>
            <div class="display-6">{{ $totalMaterials }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card h-100"><div class="card-body">
            <div class="text-muted small">Stok menipis</div>
            <div class="display-6" style="color: var(--sf-gold-dark)">{{ $lowCount }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card h-100"><div class="card-body">
            <div class="text-muted small">Stok habis</div>
            <div class="display-6 text-danger">{{ $emptyCount }}</div>
        </div></div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-white fw-semibold">Pergerakan stok 7 hari terakhir</div>
    <div class="card-body">
        <canvas id="stockChart" height="110"></canvas>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Perlu restok</div>
            <ul class="list-group list-group-flush">
                @forelse ($needRestock as $m)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $m->name }}</span>
                        <span>
                            {{ $m->stock }} / {{ $m->min_stock }} {{ $m->unit }}
                            @if ($m->stock <= 0)
                                <span class="badge text-bg-danger">Habis</span>
                            @else
                                <span class="badge text-bg-warning">Menipis</span>
                            @endif
                        </span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Semua stok aman.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Mutasi terbaru</span>
                <a href="{{ route('admin.stock.index') }}" class="small">Lihat semua</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($recent as $mv)
                    @php $color = ['masuk' => 'success', 'keluar' => 'primary', 'dibuang' => 'danger'][$mv->type]; @endphp
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>
                            {{ $mv->material->name ?? '-' }}
                            <span class="badge text-bg-{{ $color }}">{{ ucfirst($mv->type) }}</span>
                        </span>
                        <span class="text-muted small text-nowrap">
                            {{ $mv->type === 'masuk' ? '+' : '-' }}{{ $mv->qty }} · {{ $mv->created_at->format('d M H:i') }}
                        </span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada mutasi.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('stockChart'), {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [
                { label: 'Masuk', data: @json($masuk), backgroundColor: '#8fae93', borderRadius: 6 },
                { label: 'Keluar / dibuang', data: @json($keluar), backgroundColor: '#f2a7c3', borderRadius: 6 },
            ],
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
        },
    });
</script>
@endsection