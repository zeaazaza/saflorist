@extends('layouts.admin')
@section('title', 'Edit Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center my-2 mb-4">
    <h1 class="h4 mb-0">Edit Produk</h1>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card p-4" style="max-width: 720px;">
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select" required>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Harga Mulai (Rp)</label>
                <input type="number" name="price_start" value="{{ old('price_start', $product->price_start) }}" min="0" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Ganti Foto (Opsional)</label>
                <input type="file" name="image" accept="image/*" class="form-control">
                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="" class="mt-2" style="height:56px;border-radius:10px;">
                @endif
            </div>
            <div class="col-12">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $product->description) }}</textarea>
            </div>
            <div class="col-12 d-flex gap-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_ready" value="1" id="isReady" @checked(old('is_ready', $product->is_ready))>
                    <label class="form-check-label" for="isReady">Stok Ready</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" @checked(old('is_active', $product->is_active))>
                    <label class="form-check-label" for="isActive">Tampilkan di Katalog</label>
                </div>
            </div>
        </div>
        <button class="btn btn-primary mt-4">Simpan Perubahan</button>
    </form>
</div>
@endsection