@extends('layouts.saflorist')

@section('title', 'Paket Contoh - Saflorist')

@section('content')
<h1 class="mb-4">Paket Contoh Buket</h1>

<div class="row">
@forelse ($packages as $package)
    @php $img = 'images/paket/paket-'.$package->id.'.jpeg'; @endphp
    <div class="col-md-4 mb-4">
        <div class="card-saf h-100 d-flex flex-column p-0 overflow-hidden">
            @if (file_exists(public_path($img)))
                <img src="{{ asset($img) }}" alt="{{ $package->name }}"
                     style="width:100%;height:230px;object-fit:cover;">
            @else
                <div class="d-flex align-items-center justify-content-center text-muted-saf"
                     style="height:230px;background:#FDF5F6;">Foto belum tersedia</div>
            @endif

            <div class="p-4 d-flex flex-column flex-grow-1">
                <h5>{{ $package->name }}</h5>
                <p>{{ $package->description }}</p>
                <p class="text-muted-saf small mb-1">{{ $package->flower_type }} · {{ $package->size ?? '-' }}</p>
                <p class="fw-bold" style="color:var(--primary-pink)">Rp {{ number_format($package->price, 0, ',', '.') }}</p>
                <a href="{{ route('packages.show', $package) }}" class="btn btn-outline-saf mt-auto">Detail</a>
            </div>
        </div>
    </div>
@empty
    <p>Belum ada paket.</p>
@endforelse
</div>

<a href="{{ route('custom.create') }}" class="btn btn-saf">Buat Buket Custom</a>
@endsection