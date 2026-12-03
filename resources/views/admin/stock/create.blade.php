@extends('layouts.admin')
@section('title', 'Catat Mutasi Stok')

@section('content')
<h1 class="h4 mb-3">Catat Mutasi Stok</h1>
<div class="card"><div class="card-body">
    <form action="{{ route('admin.stock.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label" for="material_id">Bahan</label>
            <select id="material_id" name="material_id" class="form-select @error('material_id') is-invalid @enderror">
                <option value="">Pilih Bahan</option>
                @foreach ($materials as $m)
                    <option value="{{ $m->id }}" @selected(old('material_id', $selected) == $m->id)>
                        {{ $m->name }} (Stok {{ $m->stock }} {{ ucwords($m->unit) }})
                    </option>
                @endforeach
            </select>
            @error('material_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="type">Jenis Mutasi</label>
                <select id="type" name="type" class="form-select @error('type') is-invalid @enderror">
                    <option value="masuk"   @selected(old('type', $type) == 'masuk')>Masuk (Beli / Tambah Stok)</option>
                    <option value="keluar"  @selected(old('type', $type) == 'keluar')>Keluar (Dipakai Manual)</option>
                    <option value="dibuang" @selected(old('type', $type) == 'dibuang')>Dibuang (Layu / Rusak)</option>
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
            <label class="form-label" for="note">Catatan (Opsional)</label>
            <input type="text" id="note" name="note" value="{{ old('note') }}" class="form-control"
                   placeholder="Contoh: Beli Di Pasar Bunga, Mawar Layu">
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Simpan Mutasi</button>
            <a href="{{ route('admin.stock.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div></div>
@endsection