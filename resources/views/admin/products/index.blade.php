@extends('layouts.admin')
@section('title', 'Produk Katalog')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 my-2 mb-4">
    <h1 class="h4 mb-0">Produk Katalog</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Tambah Produk</a>
</div>

<form method="GET" class="d-flex flex-wrap gap-2 mb-3">
    <div style="flex: 1; min-width: 200px;">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama produk">
    </div>
    <div style="min-width: 190px;">
        <select name="category_id" class="form-select">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-secondary">Filter</button>
    @if (request()->hasAny(['q', 'category_id']))
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Reset</a>
    @endif
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga Mulai</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($products as $p)
                @php
                    // URL foto: accessor image_url (jika ada), kalau tidak pakai file di storage publik
                    $foto = $p->image_url ?? ($p->image ? asset('storage/' . $p->image) : null);
                @endphp
                <tr>
                    <td class="text-center">
                        @if ($foto)
                            <img src="{{ $foto }}" alt="{{ $p->name }}"
                                 style="width:56px;height:56px;object-fit:cover;border-radius:10px">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="fw-bold">{{ $p->name }}</td>
                    <td>{{ $p->category->name ?? '-' }}</td>
                    <td class="text-end">Rp {{ number_format($p->price_start, 0, ',', '.') }}</td>
                    <td>
                        @if ($p->is_active)
                            <span class="badge text-bg-success">Aktif</span>
                        @else
                            <span class="badge text-bg-secondary">Nonaktif</span>
                        @endif
                        @if ($p->is_ready)
                            <span class="badge text-bg-warning">Ready</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus produk {{ $p->name }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada produk.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
{{-- Pagination Bootstrap 5 dipanggil langsung (tidak bergantung pada AppServiceProvider / cache config) --}}
<style>
    .pg-wrap svg{width:1rem;height:1rem}
    .pg-wrap p.small{display:none}
    /* tampilkan nomor halaman juga di layar kecil, sembunyikan versi Previous/Next saja */
    .pg-wrap nav > div:first-child{display:none !important}
    .pg-wrap nav > div:last-child{display:flex !important; justify-content:center; width:100%}
    .pg-wrap .pagination{gap:.35rem; flex-wrap:wrap; justify-content:center; margin:0}
    .pg-wrap .page-link{border-radius:999px !important; border:1px solid rgba(178,74,92,.25); color:#8e2a3b; background:rgba(255,255,255,.9); min-width:2.2rem; text-align:center; padding:.35rem .75rem}
    .pg-wrap .page-link:hover{background:#fbe3e8; color:#8e2a3b}
    .pg-wrap .page-item.active .page-link{background:linear-gradient(135deg,#b24a5c,#8e2a3b); border-color:transparent; color:#fff}
    .pg-wrap .page-item.disabled .page-link{opacity:.45}
</style>
<div class="mt-3 pg-wrap">{{ $products->links('pagination::bootstrap-5') }}</div>
@endsection