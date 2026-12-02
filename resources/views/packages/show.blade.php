@extends('layouts.saflorist')
@section('title', $package->name . ' - Saflorist')
@section('content')
@php $img = 'images/paket/paket-'.$package->id.'.jpeg'; @endphp

<div class="card">
    <div class="card-body p-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-5">
                @if (file_exists(public_path($img)))
                    <img src="{{ asset($img) }}" alt="{{ $package->name }}"
                         class="w-100 rounded"
                         style="aspect-ratio: 4 / 5; object-fit: cover; object-position: center;">
                @else
                    <div class="d-flex align-items-center justify-content-center meta rounded"
                         style="aspect-ratio: 4 / 5; background:#FDF5F6;">Foto belum tersedia</div>
                @endif
            </div>

            <div class="col-md-7">
                <h2 class="mb-3" style="font-size: 2.2rem;">{{ $package->name }}</h2>
                <p class="mb-4" style="font-size: 1.15rem; line-height: 1.7; color: #5a5054;">
                    {{ $package->description }}
                </p>

                <ul class="list-group mb-4" style="font-size: 1.15rem;">
                    <li class="list-group-item py-3">Bunga: {{ $package->flower_type }}</li>
                    <li class="list-group-item py-3">Kertas: {{ $package->paper ?? '-' }}</li>
                    <li class="list-group-item py-3">Warna kertas: {{ $package->paper_color ?? '-' }}</li>
                    <li class="list-group-item py-3">Ukuran: {{ $package->size ?? '-' }}</li>
                    <li class="list-group-item py-3 price" style="font-size: 1.3rem;">
                        Harga: Rp {{ number_format($package->price, 0, ',', '.') }}
                    </li>
                </ul>

                <div class="d-flex gap-2">
                    <a href="{{ route('packages.index') }}" class="btn btn-outline-rose px-4 py-2 fs-5">Kembali</a>

                    <form action="{{ route('packages.buy', $package) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-rose px-4 py-2 fs-5">Beli</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection