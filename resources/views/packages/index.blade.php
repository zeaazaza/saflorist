@extends('layouts.app')
@section('title', 'Katalog Buket - Saflorist')

@section('content')
<section class="hero">
    <div class="container py-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <p class="kicker mb-2">Halo{{ auth()->check() ? ', '.auth()->user()->name : '' }}</p>
                <h1 class="mb-3">Pilih buket untuk setiap momen</h1>
                <p class="text-muted mb-4" style="max-width:34rem">
                    Pilih paket yang sudah jadi, atau susun buket sendiri sesuai bunga, warna, dan kertas yang Anda mau.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#katalog" class="btn btn-primary">Lihat Paket</a>
                    <a href="{{ route('custom.create') }}" class="btn btn-outline-dark">Buat buket custom</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="trust flex-column mt-0">
                    <div><i class="bi bi-brush"></i> Bisa dicustom sesuai keinginan</div>
                    <div><i class="bi bi-credit-card"></i> Bayar DP secara online</div>
                    <div><i class="bi bi-truck"></i> Pantau status pesanan kapan saja</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="katalog">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
            <h2 class="section-title mb-0">Paket buket</h2>
            <form method="GET" action="{{ route('packages.index') }}" class="d-flex flex-wrap gap-2">
                @if ($type)<input type="hidden" name="jenis" value="{{ $type }}">@endif
                <input type="search" name="q" value="{{ $q }}" class="form-control" style="width:15rem" placeholder="Cari buket..." aria-label="Cari buket">
                <select name="urut" class="form-select" style="width:auto" aria-label="Urutkan" onchange="this.form.submit()">
                    <option value="">Terbaru</option>
                    <option value="termurah" @selected($sort === 'termurah')>Harga terendah</option>
                    <option value="termahal" @selected($sort === 'termahal')>Harga tertinggi</option>
                </select>
                <button class="btn btn-primary" type="submit">Cari</button>
            </form>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('packages.index', array_filter(['q' => $q, 'urut' => $sort])) }}"
               class="chip {{ $type ? '' : 'rose' }} text-decoration-none">Semua</a>
            @foreach ($types as $t)
                <a href="{{ route('packages.index', array_filter(['q' => $q, 'urut' => $sort, 'jenis' => $t])) }}"
                   class="chip {{ $type === $t ? 'rose' : '' }} text-decoration-none">{{ $t }}</a>
            @endforeach
        </div>

        <div class="row g-4">
            @forelse ($packages as $package)
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card-s hover h-100 d-flex flex-column">
                        <a href="{{ route('packages.show', $package) }}" class="thumb t{{ $loop->index % 3 }} text-decoration-none">
                            @if ($package->image)
                                <img src="{{ asset($package->image) }}" alt="{{ $package->name }}" loading="lazy">
                            @else
                                <i class="bi bi-flower2" aria-hidden="true"></i>
                            @endif
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <h3 class="h6 mb-1">{{ $package->name }}</h3>
                            <p class="small text-muted mb-2">{{ \Illuminate\Support\Str::limit($package->description, 70) }}</p>
                            <div class="d-flex gap-1 mb-3">
                                <span class="chip">{{ $package->flower_type }}</span>
                                @if ($package->size)<span class="chip rose">{{ $package->size }}</span>@endif
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="price">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                                <a href="{{ route('packages.show', $package) }}" class="btn btn-primary btn-sm">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty card-s">
                        <i class="bi bi-search"></i>
                        Tidak ada buket yang cocok. Coba kata kunci lain atau
                        <a href="{{ route('packages.index') }}">lihat semua buket</a>.
                    </div>
                </div>
            @endforelse
        </div>

        <div class="band p-4 p-md-5 mt-5 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h3 class="mb-1">Tidak menemukan yang cocok?</h3>
                <p class="mb-0 opacity-75">Susun buket sendiri, admin akan mengonfirmasi harganya.</p>
            </div>
            <a href="{{ route('custom.create') }}" class="btn btn-primary">Buat buket custom</a>
        </div>
    </div>
</section>
@endsection