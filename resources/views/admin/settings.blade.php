@extends('layouts.admin')
@section('title', 'Pengaturan Toko')

@section('content')
<div class="d-flex justify-content-between align-items-center my-2 mb-4">
    <h1 class="h4 mb-0">Pengaturan Toko</h1>
</div>

<div class="card p-4" style="max-width: 640px;">
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nomor WhatsApp Toko / CS</label>
            <input type="text" name="wa_number" value="{{ old('wa_number', $settings['wa_number'] ?? '081234567890') }}" class="form-control" required>
            <small class="text-muted">Dipakai untuk tombol hubungi admin di halaman pelanggan.</small>
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat Toko</label>
            <input type="text" name="store_address" value="{{ old('store_address', $settings['store_address'] ?? 'Kediri, Jawa Timur') }}" class="form-control">
        </div>
        <div class="mb-4">
            <label class="form-label">Jam Operasional</label>
            <input type="text" name="open_hours" value="{{ old('open_hours', $settings['open_hours'] ?? '08.00 - 20.00 WIB') }}" class="form-control">
        </div>
        <button class="btn btn-primary">Simpan Pengaturan</button>
    </form>
</div>
@endsection