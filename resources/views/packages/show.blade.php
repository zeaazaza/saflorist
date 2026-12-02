@extends('layouts.app')
@section('title', $package->name.' - Saflorist')

@section('content')
<section class="section">
    <div class="container">
        <a href="{{ route('packages.index') }}" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke paket</a>

        <div class="row g-4 mt-1">
            <div class="col-md-6">
                <div class="card-s overflow-hidden">
                    <div class="thumb" style="border-radius:0">
                        @if ($package->image)
                            <img src="{{ asset($package->image) }}" alt="{{ $package->name }}">
                        @else
                            <i class="bi bi-flower2" aria-hidden="true"></i>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <h1 class="mb-2">{{ $package->name }}</h1>
                <p class="price fs-3 mb-3">Rp {{ number_format($package->price, 0, ',', '.') }}</p>
                <p class="text-muted">{{ $package->description }}</p>

                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Bunga</span><strong>{{ $package->flower_type }}</strong></li>
                    <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Kertas</span><strong>{{ $package->paper ?? '-' }}</strong></li>
                    <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Warna kertas</span><strong>{{ $package->paper_color ?? '-' }}</strong></li>
                    <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Ukuran</span><strong>{{ $package->size ?? '-' }}</strong></li>
                </ul>

                <a href="{{ route('custom.create') }}" class="btn btn-primary">Custom dari paket ini</a>
            </div>
        </div>
    </div>
</section>
@endsection