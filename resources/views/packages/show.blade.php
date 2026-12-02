@extends('layouts.saflorist')
@section('title', $package->name . ' - Saflorist')
@section('content')
@php $img = 'images/paket/paket-'.$package->id.'.jpeg'; @endphp

<div class="card-saf">
    <div class="row g-4">
        <div class="col-md-5">
            @if (file_exists(public_path($img)))
                <img src="{{ asset($img) }}" alt="{{ $package->name }}"
                     class="img-fluid rounded" style="width:100%;object-fit:cover;">
            @else
                <div class="d-flex align-items-center justify-content-center text-muted-saf rounded"
                     style="height:300px;background:#FDF5F6;">Foto belum tersedia</div>
            @endif
        </div>

        <div class="col-md-7">
            <h2>{{ $package->name }}</h2>
            <p class="text-muted-saf">{{ $package->description }}</p>

            <ul class="list-group mb-3">
                <li class="list-group-item">Bunga: {{ $package->flower_type }}</li>
                <li class="list-group-item">Kertas: {{ $package->paper ?? '-' }}</li>
                <li class="list-group-item">Warna kertas: {{ $package->paper_color ?? '-' }}</li>
                <li class="list-group-item">Ukuran: {{ $package->size ?? '-' }}</li>
                <li class="list-group-item fw-bold" style="color:var(--primary-pink)">
                    Harga: Rp {{ number_format($package->price, 0, ',', '.') }}
                </li>
            </ul>

            <div class="d-flex gap-2">
                <a href="{{ route('packages.index') }}" class="btn btn-outline-saf">Kembali</a>

                <form action="{{ route('packages.buy', $package) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-saf">Beli</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection