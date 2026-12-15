@extends('layouts.admin')
@section('title', 'Tambah Opsi Custom')

@section('content')
<div class="d-flex justify-content-between align-items-center my-2 mb-4">
    <h1 class="h4 mb-0">Tambah Opsi Custom</h1>
    <a href="{{ route('admin.custom-options.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card p-4" style="max-width: 640px;">
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('admin.custom-options.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Grup Opsi</label>
            <select name="group" class="form-select" required>
                <option value="">-- Pilih Grup --</option>
                @foreach ($groups as $key => $label)
                    <option value="{{ $key }}" @selected(old('group') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Opsi</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Contoh: Mawar Merah / Cellophane" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Biaya Tambahan (Rp)</label>
            <input type="number" name="extra_price" value="{{ old('extra_price', 0) }}" min="0" class="form-control" required>
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="optActive" @checked(old('is_active', true))>
            <label class="form-check-label" for="optActive">Aktif</label>
        </div>
        <button class="btn btn-primary">Simpan Opsi</button>
    </form>
</div>
@endsection