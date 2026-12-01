@extends('layouts.admin')
@section('title', 'Catat mutasi stok')

@section('content')
<h1 class="h4 mb-3">Catat mutasi stok</h1>
<div class="card"><div class="card-body">
    <form action="{{ route('admin.stock.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label" for="material_id">Bahan</label>
            <select id="material_id" name="material_id" class="form-select @error('material_id') is-invalid @enderror">
                <option value="">Pilih bahan</option>
                @foreach ($materials as $m)
                    <option value="{{ $m->id }}" @selected(old('material_id', $selected) == $m->id)>
                        {{ $m->name }} (stok {{ $m->stock }} {{ $m->unit }})
                    </option>
                @endforeach
            </select>
            @error('material_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="type">Jenis mutasi</label>
                <select id="type" name="type" class="form-select @error('type') is-invalid @enderror">
                    <option value="masuk"   @selected(old('type', $type) == 'masuk')>Masuk (beli / tambah stok)</option>
                    <option value="keluar"  @selected(old('type', $type) == 'keluar')>Keluar (dipakai manual)</option>
                    <option value="dibuang" @selected(old('type', $type) == 'dibuang')>Dibuang (layu / rusak)</option>
                </select>
                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="qty">Jumlah</label>
                <input type="number" min="1" id="qty" name="qty" value="{{ old('qty') }}"
                       class="form-control @error('qty') is-invalid @enderror">
                @error('qty') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label" for="note">Catatan (opsional)</label>
            <input type="text" id="note" name="note" value="{{ old('note') }}" class="form-control"
                   placeholder="Contoh: beli di pasar bunga, mawar layu">
        </div>

        <button class="btn btn-primary">Simpan mutasi</button>
        <a href="{{ route('admin.stock.index') }}" class="btn btn-primary">Batal</a>
</div></div>
@endsection