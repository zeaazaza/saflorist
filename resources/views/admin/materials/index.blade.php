@extends('layouts.admin')
@section('title', 'Bahan')

@section('content')

<style>
    /* Mengatur posisi judul dan tombol */
    .admin-page-head {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin: 0 0 22px;
        min-height: 48px;
    }

    .admin-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
    }

    .admin-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }
</style>

{{-- Judul dan tombol aksi --}}
<div class="admin-page-head">
    <h1 class="mb-0">Bahan</h1>

    <div class="admin-actions">
        <a href="{{ route('admin.materials.create') }}" class="btn btn-primary">
            Tambah Bahan
        </a>

        <a href="{{ route('admin.materials.export-pdf') }}" class="btn btn-outline-primary">
            Ekspor PDF
        </a>

        <a href="{{ route('admin.materials.export') }}" class="btn btn-outline-primary">
            Ekspor Excel
        </a>
    </div>
</div>

{{-- Peringatan stok --}}
@if ($lowCount > 0)
    <div class="alert alert-warning d-flex justify-content-between align-items-center">
        <span>{{ $lowCount }} bahan hampir habis atau sudah habis.</span>
        <a href="{{ route('admin.materials.index', ['low' => 1]) }}" class="btn btn-sm btn-warning">
            Lihat
        </a>
    </div>
@endif

{{-- Pencarian --}}
<form method="GET" class="admin-toolbar">
    <div style="flex: 1; min-width: 220px;">
        <input
            type="text"
            name="q"
            value="{{ request('q') }}"
            class="form-control"
            placeholder="Cari nama bahan">
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-secondary">Cari</button>

        @if (request()->hasAny(['q', 'low']))
            <a href="{{ route('admin.materials.index') }}" class="btn btn-secondary">
                Reset
            </a>
        @endif
    </div>
</form>

{{-- Tabel bahan --}}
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

                    <td class="text-end">
                        {{ $m->stock }} {{ $m->unit }}
                    </td>

                    <td class="text-end">
                        {{ $m->min_stock }} {{ $m->unit }}
                    </td>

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
                        <a href="{{ route('admin.stock.create', ['material_id' => $m->id, 'type' => 'dibuang']) }}"
                           class="btn btn-sm btn-outline-secondary">
                            Buang
                        </a>

                        <a href="{{ route('admin.materials.edit', $m) }}"
                           class="btn btn-sm btn-outline-primary">
                            Edit
                        </a>

                        <form
                            action="{{ route('admin.materials.destroy', $m) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Hapus bahan {{ $m->name }}? Riwayat mutasinya tetap tersimpan.')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-outline-danger">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Belum ada bahan. Klik "Tambah bahan" untuk mulai.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
<div class="mt-3">
    {{ $materials->links() }}
</div>

@endsection