@extends('layouts.admin')
@section('title', 'Bahan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Bahan</h1>
        <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('admin.materials.create') }}" class="btn btn-primary">Tambah bahan</a>
        <a href="{{ route('admin.stock.create') }}" class="btn btn-outline-success">Catat stok masuk</a>
        <a href="{{ route('admin.materials.export-pdf') }}" class="btn btn-outline-primary">Ekspor PDF</a>
        <a href="{{ route('admin.materials.export') }}" class="btn btn-outline-primary">Ekspor Excel</a>
    </div>

    <h1 class="h4 mb-3">Bahan</h1>
</div>

@if ($lowCount > 0)
    <div class="alert alert-warning d-flex justify-content-between align-items-center">
        <span>{{ $lowCount }} bahan hampir habis atau sudah habis.</span>
        <a href="{{ route('admin.materials.index', ['low' => 1]) }}" class="btn btn-sm btn-warning">Lihat</a>
    </div>
@endif

<form method="GET" class="row g-2 mb-3">
    <div class="col-12 col-md-6">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama bahan">
    </div>
    <div class="col-auto">
        <button class="btn btn-secondary">Cari</button>
        @if (request()->hasAny(['q', 'low']))
            <a href="{{ route('admin.materials.index') }}" class="btn btn-link">Reset</a>
        @endif
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th class="text-end">Stok</th>
                    <th class="text-end">Minimum</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($materials as $m)
                <tr>
                    <td>{{ $m->name }}</td>
                    <td class="text-end">{{ $m->stock }} {{ $m->unit }}</td>
                    <td class="text-end">{{ $m->min_stock }} {{ $m->unit }}</td>
                    <td>
                        @if ($m->stock <= 0)
                            <span class="badge text-bg-danger">Habis</span>
                        @elseif ($m->isLow())
                            <span class="badge text-bg-warning">Menipis</span>
                        @else
                            <span class="badge text-bg-success">Aman</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.stock.create', ['material_id' => $m->id, 'type' => 'dibuang']) }}" class="btn btn-sm btn-outline-secondary">Buang</a>
                        <a href="{{ route('admin.materials.edit', $m) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.materials.destroy', $m) }}" method="POST" class="d-inline"
                             onsubmit="return confirm('Hapus bahan {{ $m->name }}? Riwayat mutasinya tetap tersimpan.')"
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada bahan. Klik "Tambah bahan" untuk mulai.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $materials->links() }}</div>
@endsection