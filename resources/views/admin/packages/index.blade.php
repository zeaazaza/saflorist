@extends('layouts.admin')
@section('title', 'Paket Contoh')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 my-2 mb-4">
    <h1 class="h4 mb-0">Paket Contoh</h1>
    <a href="{{ route('admin.packages.create') }}" class="btn btn-primary">Tambah Paket</a>
</div>

<form method="GET" class="d-flex flex-wrap gap-2 mb-3">
    <div style="flex: 1; min-width: 220px;">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama paket atau jenis bunga">
    </div>
    <button class="btn btn-secondary">Cari</button>
    @if (request('q'))
        <a href="{{ route('admin.packages.index') }}" class="btn btn-link">Reset</a>
    @endif
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Foto</th>
                    <th>Nama Paket</th>
                    <th>Jenis Bunga</th>
                    <th>Ukuran</th>
                    <th class="text-end">Harga</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($packages as $pkg)
                <tr>
                    <td class="text-center">
                        @if ($pkg->image)
                            <img src="{{ asset($pkg->image) }}" alt="{{ $pkg->name }}" style="width:48px;height:48px;object-fit:cover;border-radius:10px;">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="fw-bold">{{ $pkg->name }}</td>
                    <td>{{ $pkg->flower_type }}</td>
                    <td>{{ $pkg->size ?? '-' }}</td>
                    <td class="text-end">Rp {{ number_format($pkg->price, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $pkg->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $pkg->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.packages.edit', $pkg) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.packages.destroy', $pkg) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus paket {{ $pkg->name }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada paket contoh.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $packages->links() }}</div>
@endsection