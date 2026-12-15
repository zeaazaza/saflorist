@extends('layouts.admin')
@section('title', 'Kategori Produk')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 my-2 mb-4">
    <h1 class="h4 mb-0">Kategori Produk</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Tambah Kategori</a>
</div>

<form method="GET" class="d-flex flex-wrap gap-2 mb-3">
    <div style="flex: 1; min-width: 220px;">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama kategori">
    </div>
    <button class="btn btn-secondary">Cari</button>
    @if (request('q'))
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Reset</a>
    @endif
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Ikon</th>
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th class="text-center">Jumlah Produk</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($categories as $c)
                <tr>
                    <td class="text-center fs-5"><i class="bi bi-{{ $c->icon ?: 'flower1' }}"></i></td>
                    <td class="fw-bold">{{ $c->name }}</td>
                    <td class="text-muted">{{ $c->slug }}</td>
                    <td class="text-center">{{ $c->products_count }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $c) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus kategori {{ $c->name }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $categories->links() }}</div>
@endsection