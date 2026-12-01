@extends('layouts.admin')
@section('title', 'Mutasi stok')

@section('content')
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('admin.stock.create') }}" class="btn btn-primary">Catat mutasi</a>
    <a href="{{ route('admin.stock.export-pdf') }}" class="btn btn-outline-primary">Ekspor PDF</a>
    <a href="{{ route('admin.stock.export') }}" class="btn btn-outline-primary">Ekspor Excel</a>
</div>

<h1 class="h4 mb-3">Mutasi stok</h1>

<form method="GET" class="row g-2 mb-3">
    <div class="col-12 col-md-4">
        <select name="material_id" class="form-select">
            <option value="">Semua bahan</option>
            @foreach ($materials as $m)
                <option value="{{ $m->id }}" @selected(request('material_id') == $m->id)>{{ $m->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12 col-md-3">
        <select name="type" class="form-select">
            <option value="">Semua jenis</option>
            @foreach (['masuk', 'keluar', 'dibuang'] as $t)
                <option value="{{ $t }}" @selected(request('type') == $t)>{{ ucfirst($t) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-secondary">Filter</button>
        @if (request()->hasAny(['material_id', 'type']))
            <a href="{{ route('admin.stock.index') }}" class="btn btn-link">Reset</a>
        @endif
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Waktu</th>
                    <th>Bahan</th>
                    <th>Jenis</th>
                    <th class="text-end">Jumlah</th>
                    <th>Catatan</th>
                    <th>Dicatat oleh</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($movements as $mv)
                <tr>
                    <td class="text-nowrap">{{ $mv->created_at->format('d M Y H:i') }}</td>
                    <td>
                        {{ $mv->material->name ?? '-' }}
                        @if ($mv->material?->trashed())
                            <span class="badge text-bg-secondary">dihapus</span>
                        @endif
                    </td>
                    <td>
                        @php $color = ['masuk' => 'success', 'keluar' => 'primary', 'dibuang' => 'danger'][$mv->type]; @endphp
                        <span class="badge text-bg-{{ $color }}">{{ ucfirst($mv->type) }}</span>
                    </td>
                    <td class="text-end text-nowrap">
                        {{ $mv->type === 'masuk' ? '+' : '-' }}{{ $mv->qty }} {{ $mv->material->unit ?? '' }}
                    </td>
                    <td>{{ $mv->note ?? '-' }}</td>
                    <td>{{ $mv->user->name ?? 'Sistem' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada mutasi stok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $movements->links() }}</div>
@endsection