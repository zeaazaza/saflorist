@extends('layouts.admin')
@section('title', 'Edit bahan')

@section('content')
<h1 class="h4 mb-3">Edit bahan</h1>
<div class="card"><div class="card-body">
    <form action="{{ route('admin.materials.update', $material) }}" method="POST">
        @csrf @method('PUT')
        @include('admin.materials._form')

        <p class="text-muted small">
            Stok sekarang: <strong>{{ $material->stock }} {{ $material->unit }}</strong>.
            Untuk mengubah stok, gunakan <a href="{{ route('admin.stock.create', ['material_id' => $material->id]) }}">catat mutasi stok</a>.
        </p>

        <button class="btn btn-primary">Simpan perubahan</button>
        <a href="{{ route('admin.materials.index') }}" class="btn btn-link">Batal</a>
    </form>
</div></div>
@endsection