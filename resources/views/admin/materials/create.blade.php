@extends('layouts.admin')
@section('title', 'Tambah bahan')

@section('content')
<h1 class="h4 mb-3">Tambah bahan</h1>
<div class="card"><div class="card-body">
    <form action="{{ route('admin.materials.store') }}" method="POST">
        @csrf
        @include('admin.materials._form')

        <div class="mb-3">
            <label class="form-label" for="initial_stock">Stok awal</label>
            <input type="number" min="0" id="initial_stock" name="initial_stock" value="{{ old('initial_stock', 0) }}"
                   class="form-control @error('initial_stock') is-invalid @enderror">
            @error('initial_stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary">Simpan bahan</button>
        <a href="{{ route('admin.materials.index') }}" class="btn btn-link">Batal</a>
    </form>
</div></div>
@endsection