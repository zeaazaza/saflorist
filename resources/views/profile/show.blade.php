@extends('layouts.saflorist')

@section('title', 'Profil - Saflorist')
@section('heading', 'Profil Saya')

@section('content')
<div class="row justify-content-center py-2">
    <div class="col-lg-8 col-md-10">
        <div class="card-saf p-4 p-md-5">

            <div class="mb-4">
                <h3 class="mb-1">Profil Saya</h3>
                <p class="meta mb-0">Kelola informasi akun dan nomor telepon Anda</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success mb-4">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger mb-4">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Nama</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control form-control-lg"
                        value="{{ old('name', $user->name) }}"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label for="phone" class="form-label fw-bold">Nomor HP</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        class="form-control form-control-lg"
                        value="{{ old('phone', $user->phone ?? '') }}"
                        placeholder="Contoh: 081234567890"
                    >
                </div>

                <button type="submit" class="btn btn-saf">Simpan Perubahan</button>
            </form>

        </div>
    </div>
</div>
@endsection