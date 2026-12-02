@extends('layouts.saflorist')
@section('title', 'Profil')
@section('content')
<div class="card-saf">
    <h3 class="mb-4">Profil Saya</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="alert alert-info">
        Saldo kredit DP: Rp {{ number_format($user->dp_credit ?? 0, 0, ',', '.') }}
    </div>

    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nomor HP</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone ?? '') }}">
        </div>
        <button class="btn btn-saf">Simpan</button>
    </form>
</div>
@endsection