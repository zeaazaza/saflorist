@extends('layouts.admin')
@section('title', 'Edit Opsi Custom')

@section('content')
<div class="d-flex justify-content-between align-items-center my-2 mb-4">
    <h1 class="h4 mb-0">Edit Opsi Custom</h1>
    <a href="{{ route('admin.custom-options.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card p-4" style="max-width: 640px;">
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('admin.custom-options.update', $customOption) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Grup Opsi</label>
            <select name="group" class="form-select" required>
                @foreach ($groups as $key => $label)
                    <option value="{{ $key }}" @selected(old('group', $customOption->group) === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Opsi</label>
            <input type="text" name="name" value="{{ old('name', $customOption->name) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Biaya Tambahan (Rp)</label>
            <input type="number" name="extra_price" value="{{ old('extra_price', $customOption->extra_price) }}" min="0" class="form-control" required>
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="optActive" @checked(old('is_active', $customOption->is_active))>
            <label class="form-check-label" for="optActive">Aktif</label>
        </div>
        <button class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection