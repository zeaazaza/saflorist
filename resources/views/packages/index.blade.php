@extends('layouts.saflorist')

@section('title', 'Paket Contoh - Saflorist')
@section('heading', 'Paket Contoh Buket')

@push('head')
<style>
    /* LATAR FOTO */
    body::before {
        content: "";
        position: fixed; inset: 0; z-index: -2;
        background: url('{{ asset('images/bg-saflorist.jpg') }}') center / cover no-repeat;
        filter: blur(2px) saturate(1.05);
        transform: scale(1.05); /* menutup tepi yang ikut buram */
    }
    body::after {
        content: "";
        position: fixed; inset: 0; z-index: -1;
        background: linear-gradient(rgba(253, 241, 243, .28), rgba(251, 227, 232, .18));
    }

    /* HERO (kaca) */
    .hero-saf {
        border-radius: 22px;
        padding: 3.6rem 1.5rem;
        text-align: center;
        background: rgba(255, 255, 255, .58);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, .75);
        box-shadow: 0 14px 34px rgba(201, 102, 122, .15);
        animation: naik .6s ease both;
    }
    .hero-saf .kecil { letter-spacing: .25em; font-size: .8rem; color: var(--rose-dark); font-weight: 700; text-transform: uppercase; }
    .hero-saf h2 { font-size: 2.3rem; margin: .5rem 0 .6rem; }
    .hero-saf p { max-width: 520px; margin: 0 auto 1.4rem; color: #5a5054; }

    /* JUDUL SECTION (label kaca) */
    .judul-section {
        display: table; margin: 1.5rem auto 1.25rem; padding: .6rem 1.8rem;
        text-align: center;
        background: rgba(255, 255, 255, .65); backdrop-filter: blur(8px);
        border-radius: 999px;
    }
    .judul-section h3 { font-size: 1.7rem; margin: 0; }
    .judul-section span { color: var(--muted); font-size: .9rem; }

    /* PEMBUNGKUS GRID AGAR UKURAN CARD LEBIH RINGKAS */
    .paket-grid-wrap {
        max-width: 900px;
        margin: 0 auto;
    }

    /* KARTU PAKET (transparan tapi jelas) */
    .paket-card {
        display: block; text-decoration: none; color: inherit; height: 100%;
        background: rgba(255, 255, 255, .55);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, .75);
        border-radius: 14px; overflow: hidden;
        box-shadow: 0 8px 20px rgba(201, 102, 122, .14);
        transition: transform .25s, box-shadow .25s;
    }
    .paket-card:hover { transform: translateY(-5px); box-shadow: 0 14px 28px rgba(201, 102, 122, .24); color: inherit; }
    .paket-img { aspect-ratio: 4 / 3.8; overflow: hidden; background: #fdf5f6; }
    .paket-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s; }
    .paket-card:hover .paket-img img { transform: scale(1.06); }
    .paket-kosong { height: 100%; display: flex; align-items: center; justify-content: center; font-size: .85rem; color: var(--muted); }
    .paket-info { padding: .65rem .75rem .85rem; text-align: center; background: rgba(255, 255, 255, .72); }
    .paket-info h6 { font-family: 'Playfair Display', serif; color: var(--green-dark); font-size: .95rem; margin: 0 0 .1rem; }
    .paket-info .meta { font-size: .82rem; }
    .paket-info .harga { display: inline-block; margin-top: .35rem; padding: .12rem .7rem; background: #fde4ea; color: #b0405b; border-radius: 999px; font-weight: 700; font-size: .8rem; }
    .paket-info .btn { font-size: .78rem; padding: .22rem .9rem; }

    /* TENTANG */
    .tentang-saf {
        margin-top: 2.5rem; padding: 2rem 1.5rem; border-radius: 20px;
        background: rgba(255, 255, 255, .62); backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, .7);
        box-shadow: 0 10px 26px rgba(201, 102, 122, .1);
        display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; align-items: center;
    }
    .tentang-saf h3 { font-size: 1.6rem; }
    .tentang-saf p { color: #5a5054; margin: 0; line-height: 1.6; }

    @keyframes naik { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
    @media (max-width: 768px) {
        .tentang-saf { grid-template-columns: 1fr; }
        .hero-saf h2 { font-size: 1.8rem; }
    }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="hero-saf">
    <div class="kecil">Saflorist Kediri</div>
    <h2>Buket Cantik untuk Setiap Momen</h2>
    <p>Dirangkai dengan sepenuh hati. Pilih paket siap pesan, atau buat buket sesuai keinginan dan budget-mu.</p>
    <a href="#paket" class="btn btn-rose px-4 py-2 me-1">Lihat Paket</a>
    <a href="{{ route('custom.create') }}" class="btn btn-outline-rose px-4 py-2">Buat Custom</a>
</section>

{{-- DAFTAR PAKET --}}
<div class="judul-section" id="paket">
    <h3>Paket Populer</h3>
    <span>Pilih buket custom yang paling cocok untukmu</span>
</div>

<div class="paket-grid-wrap">
    <div class="row g-3 justify-content-center">
        @forelse ($packages as $package)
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
            <div class="col-lg-4 col-md-6 col-12">
                <a href="{{ route('packages.show', $package) }}" class="paket-card">
                    <div class="paket-img">
                        @if (file_exists(public_path($img)))
                            <img src="{{ asset($img) }}" alt="{{ $package->name }}">
                        @else
                            <div class="paket-kosong">Foto belum tersedia</div>
                        @endif
                    </div>
                    <div class="paket-info">
                        <h6>{{ $package->name }}</h6>
                        <span class="meta">{{ $package->flower_type }} · {{ $package->size ?? '-' }}</span><br>
                        <span class="harga">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                        <div>
                            <span class="btn btn-outline-saf btn-sm mt-2">Lihat Detail</span>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12"><p class="text-center meta">Belum ada paket.</p></div>
        @endforelse
    </div>
</div>

{{-- TENTANG --}}
<section class="tentang-saf">
    <div>
        <h3>Tentang Saflorist</h3>
        <p>Saflorist menyediakan bunga fresh, bunga artifisial, dan bunga pita satin untuk wisuda, hadiah, hingga momen spesial lainnya.</p>
    </div>
    <div>
        <h3>Pesan Mudah</h3>
        <p>Pilih paket atau buat buket custom, isi jadwal dan kartu ucapan, bayar lewat QRIS, lalu pantau pesananmu di halaman Riwayat Pesanan.</p>
    </div>
</section>
@endsection