@extends('layouts.admin')
@section('title', 'Tambah Paket Contoh')

@section('content')
<div class="d-flex justify-content-between align-items-center my-2 mb-4">
    <h1 class="h4 mb-0">Tambah Paket Contoh</h1>
    <a href="{{ route('admin.packages.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card p-4" style="max-width: 720px;">
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('admin.packages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Paket</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price') }}" min="0" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Jenis Bunga</label>
                <input type="text" name="flower_type" value="{{ old('flower_type') }}" class="form-control" placeholder="Fresh Flower / Artificial / Satin" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Ukuran</label>
                <input type="text" name="size" value="{{ old('size') }}" class="form-control" placeholder="Mini / Medium / Large">
            </div>
            <div class="col-md-6">
                <label class="form-label">Kertas Wrapping</label>
                <input type="text" name="paper" value="{{ old('paper') }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Warna Kertas</label>
                <input type="text" name="paper_color" value="{{ old('paper_color') }}" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label">Foto Paket</label>
                <input type="file" name="image" accept="image/*" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="pkgActive" @checked(old('is_active', true))>
                    <label class="form-check-label" for="pkgActive">Aktif</label>
                </div>
            </div>
        </div>
        <button class="btn btn-primary mt-4">Simpan Paket</button>
    </form>
</div>
@endsection