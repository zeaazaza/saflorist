@extends('layouts.saflorist')

@section('title', 'Paket Contoh - Saflorist')
@section('heading', 'Paket Contoh Buket')

@section('content')
<div class="row">
@forelse ($packages as $package)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $package->name }}</h5>
                <p class="card-text">{{ $package->description }}</p>
                <p class="meta mb-1">{{ $package->flower_type }} · {{ $package->size ?? '-' }}</p>
                <p class="price">Rp {{ number_format($package->price, 0, ',', '.') }}</p>
                <a href="{{ route('packages.show', $package) }}" class="btn btn-outline-rose mt-auto">Detail</a>
            </div>
        </div>
    </div>
@empty
    <p>Belum ada paket.</p>
@endforelse
</div>

<a href="{{ route('custom.create') }}" class="btn btn-rose px-4 py-2">Buat Buket Custom</a>
@endsection