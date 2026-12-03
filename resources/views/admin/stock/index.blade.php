@extends('layouts.admin')
@section('title', 'Mutasi Stok')

@section('content')

<style>
    /* Tata letak judul dan tombol */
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

    /* Tata letak filter */
    .admin-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }

    .admin-filter-material {
        flex: 1;
        min-width: 220px;
    }

    .admin-filter-type {
        flex: 1;
        min-width: 180px;
    }
</style>

{{-- Judul dan Tombol Aksi --}}
<div class="admin-page-head">
    <h1 class="mb-0">Mutasi Stok</h1>

    <div class="admin-actions">
        <a href="{{ route('admin.stock.create') }}"
           class="btn btn-primary">
            Catat Mutasi
        </a>

        <a href="{{ route('admin.stock.export-pdf') }}"
           class="btn btn-outline-primary">
            Ekspor PDF
        </a>

        <a href="{{ route('admin.stock.export') }}"
           class="btn btn-outline-primary">
            Ekspor Excel
        </a>
    </div>
</div>

{{-- Filter Mutasi --}}
<form method="GET" class="admin-toolbar">

    <div class="admin-filter-material">
        <select name="material_id" class="form-select">
            <option value="">Semua Bahan</option>

            @foreach ($materials as $m)
                <option value="{{ $m->id }}"
                    @selected(request('material_id') == $m->id)>
                    {{ $m->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="admin-filter-type">
        <select name="type" class="form-select">
            <option value="">Semua Jenis</option>

            @foreach (['masuk', 'keluar', 'dibuang'] as $t)
                <option value="{{ $t }}"
                    @selected(request('type') == $t)>
                    {{ ucfirst($t) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-secondary">
            Filter
        </button>

        @if (request()->hasAny(['material_id', 'type']))
            <a href="{{ route('admin.stock.index') }}"
               class="btn btn-link">
                Reset
            </a>
        @endif
    </div>

</form>

{{-- Tabel Riwayat Mutasi --}}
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
                    <th>Dicatat Oleh</th>
                </tr>
            </thead>

            <tbody>
            @forelse ($movements as $mv)
                <tr>

                    <td class="text-nowrap">
                        {{ $mv->created_at->format('d M Y H:i') }}
                    </td>

                    <td>
                        {{ $mv->material->name ?? '-' }}

                        @if ($mv->material?->trashed())
                            <span class="badge text-bg-secondary">
                                Dihapus
                            </span>
                        @endif
                    </td>

                    <td>
                        @php
                            $color = [
                                'masuk' => 'success',
                                'keluar' => 'primary',
                                'dibuang' => 'danger'
                            ][$mv->type];
                        @endphp

                        <span class="badge text-bg-{{ $color }}">
                            {{ ucfirst($mv->type) }}
                        </span>
                    </td>

                    <td class="text-end text-nowrap">
                        {{ $mv->type === 'masuk' ? '+' : '-' }}{{ $mv->qty }}
                        {{ $mv->material->unit ?? '' }}
                    </td>

                    <td>
                        {{ $mv->note ?? '-' }}
                    </td>

                    <td>
                        {{ $mv->user->name ?? 'Sistem' }}
                    </td>

                </tr>

            @empty
                <tr>
                    <td colspan="6"
                        class="text-center text-muted py-4">
                        Belum Ada Mutasi Stok.
                    </td>
                </tr>
            @endforelse
            </tbody>

        </table>
    </div>
</div>

{{-- Pagination --}}
<div class="mt-3">
    {{ $movements->links() }}
</div>

@endsection