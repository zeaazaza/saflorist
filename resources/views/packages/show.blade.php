@extends('layouts.saflorist')
@section('title', $package->name . ' - Saflorist')
@section('heading', 'Detail Paket')
@section('content')
@php
    $imageMap = [
        'Buket Mawar Merah Edisi Ulang Tahun' => 'paket-4.jpeg',
        'Buket Boneka Biru'                  => 'paket-5.jpeg',
        'Buket Mawar Lily'                   => 'paket-6.jpeg',
        'Buket Campuran Camilan'             => 'paket-7.jpeg',
        'Buket Musim Gugur'                  => 'paket-8.jpeg',
        'Buket Kalem'                        => 'paket-9.jpeg',
        'Buket Bunga Kering Edelweiss'       => 'paket-10.jpeg',
        'Buket Susu Ultra Milk'              => 'paket-11.jpeg',
        'Buket Thumbelina'                   => 'paket-12.jpeg',
        'Kotak Paket Boneka'                 => 'paket-13.jpeg',
        'Buket Uang'                         => 'paket-14.jpeg',
        'Buket Rokok dan Kopi'               => 'paket-15.jpeg',
    ];
    $fileName = $imageMap[$package->name] ?? ('paket-' . $package->id . '.jpeg');
    $img = 'images/paket/' . $fileName;
@endphp

<style>
/* LATAR FOTO (sama dengan halaman paket) */
body::before {
    content: "";
    position: fixed; inset: 0; z-index: -2;
    background: url('{{ asset('images/bgPelanggan.jpg') }}') center / cover no-repeat;
    filter: blur(2px) saturate(1.05);
    transform: scale(1.05);
}
body::after {
    content: "";
    position: fixed; inset: 0; z-index: -1;
    background: linear-gradient(rgba(253, 241, 243, .28), rgba(251, 227, 232, .18));
}

/* KARTU KACA */
.detail-card {
    background: rgba(255, 255, 255, .72);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, .8);
    border-radius: 20px;
    box-shadow: 0 18px 40px rgba(196, 86, 110, .18);
    animation: naik .6s ease both;
}
@keyframes naik {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: none; }
}

.detail-img { transition: transform .35s ease; }
.detail-card:hover .detail-img { transform: scale(1.03); }

.harga {
    display: inline-block;
    padding: .25rem .9rem;
    background: #fde4ea;
    color: #b0405b;
    border-radius: 999px;
    font-weight: 700;
}

.btn-beli { transition: transform .2s, box-shadow .2s; }
.btn-beli:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(196, 86, 110, .3); }
</style>

<div class="row justify-content-center">
    <div class="col-lg-9 col-xl-8">
        <div class="card detail-card">
            <div class="card-body p-3 p-md-4">
                <div class="row g-3 g-md-4 align-items-center">
                    <div class="col-md-5">
                        @if (file_exists(public_path($img)))
                            <img src="{{ asset($img) }}" alt="{{ $package->name }}"
                                 class="w-100 rounded detail-img"
                                 style="max-height: 340px; object-fit: cover; object-position: center;">
                        @else
                            <div class="d-flex align-items-center justify-content-center meta rounded"
                                 style="height: 280px; background:#FDF5F6; font-size:.9rem;">Foto belum tersedia</div>
                        @endif
                    </div>

                    <div class="col-md-7">
                        <h2 class="mb-2" style="font-size: 1.55rem;">{{ $package->name }}</h2>
                        <p class="mb-3" style="font-size: 0.95rem; line-height: 1.5; color: #5a5054;">
                            {{ $package->description }}
                        </p>

                        <ul class="list-group list-group-flush mb-3" style="font-size: 0.92rem;">
                            <li class="list-group-item px-0 py-2 bg-transparent">Bunga: <strong>{{ $package->flower_type }}</strong></li>
                            <li class="list-group-item px-0 py-2 bg-transparent">Kertas: <strong>{{ $package->paper ?? '-' }}</strong></li>
                            <li class="list-group-item px-0 py-2 bg-transparent">Warna kertas: <strong>{{ $package->paper_color ?? '-' }}</strong></li>
                            <li class="list-group-item px-0 py-2 bg-transparent">Ukuran: <strong>{{ $package->size ?? '-' }}</strong></li>
                            <li class="list-group-item px-0 py-2 bg-transparent price" style="font-size: 1.05rem;">
                                Harga: <span class="harga">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                            </li>
                        </ul>

                        <div class="d-flex gap-2">
                            <a href="{{ route('packages.index') }}" class="btn btn-outline-rose btn-sm px-3 py-2">Kembali</a>

                            @auth
                                <form action="{{ route('packages.buy', $package) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-rose btn-sm px-4 py-2 btn-beli">Beli</button>
                                </form>
                            @else
                                {{-- tamu: login dulu, setelah itu kembali ke halaman paket ini --}}
                                <a href="{{ url('/paket/' . $package->id . '/beli') }}" class="btn btn-rose btn-sm px-4 py-2 btn-beli">
                                    <i class="bi bi-lock-fill me-1"></i>Masuk untuk Membeli
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection