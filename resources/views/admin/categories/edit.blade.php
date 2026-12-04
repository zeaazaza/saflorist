@extends('layouts.admin')
@section('title', 'Edit Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center my-2 mb-4">
    <h1 class="h4 mb-0">Edit Kategori</h1>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card p-4" style="max-width: 640px;">
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Nama Ikon Bootstrap Icons</label>
            <input type="text" name="icon" value="{{ old('icon', $category->icon) }}" class="form-control">
        </div>
        <button class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection