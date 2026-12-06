@extends('layouts.saflorist')

@section('title', 'Detail Pesanan - Saflorist')
@section('heading', 'Detail Pesanan')

@section('content')
@php
    $req = $order->customRequest;
    $statusLabel = collect(\App\Services\OrderService::STATUS)->map(fn ($s) => $s[0])->all();
    $__b = ['warn' => 'bg-warning text-dark', 'info' => 'bg-info text-dark', 'ok' => 'bg-success', 'done' => 'bg-success', 'bad' => 'bg-danger'];
    $statusBadge = collect(\App\Services\OrderService::STATUS)->map(fn ($s) => $__b[$s[2]] ?? 'bg-secondary')->all();
@endphp

<div class="row justify-content-center py-2">
    <div class="col-lg-8 col-md-10">
        <div class="card-saf p-4 p-md-5">

            {{-- Header Kode & Status --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4 border-bottom">
                <div>
                    <h3 class="mb-1">Detail Pesanan {{ $order->code }}</h3>
                    <p class="meta mb-0">Rincian informasi pesanan Anda</p>
                </div>
                <span class="badge {{ $statusBadge[$order->status] ?? 'bg-secondary' }} px-3 py-2 fs-6">
                    {{ $statusLabel[$order->status] ?? $order->status }}
                </span>
            </div>

            {{-- Pelacakan pesanan: timeline vertikal (riwayat status, sama dengan yang dilihat admin) --}}
            @php
                $order->loadMissing('logs');
                $trkLogs = $order->logs->sortByDesc('id')->values();
                // pesanan lama yang belum punya riwayat: tampilkan status saat ini
                if ($trkLogs->isEmpty()) {
                    $trkLogs = collect([(object) ['status' => $order->status, 'note' => 'Pesanan dibuat', 'created_at' => $order->created_at]]);
                }
            @endphp
            <div class="trk mb-4">
                <h6 class="fw-bold text-uppercase meta mb-0">Pelacakan Pesanan</h6>
                <ol class="trk-list">
                    @foreach ($trkLogs as $i => $log)
                        <li class="{{ $i === 0 ? 'is-now' : '' }}">
                            <span class="trk-dot"><i class="bi {{ $i === 0 ? 'bi-flower1' : 'bi-check-lg' }}"></i></span>
                            <div class="trk-title">{{ \App\Services\OrderService::meta($log->status)[0] }}</div>
                            @if (! empty($log->note))<div class="trk-note">{{ $log->note }}</div>@endif
                            <div class="trk-time">{{ optional($log->created_at)->translatedFormat('d M Y, H:i') }}</div>
                        </li>
                    @endforeach
                </ol>
            </div>

            <style>
                .trk{background:linear-gradient(135deg,#fff7f9,#f3f8f4); border:1px solid rgba(194,87,122,.15); border-radius:20px; padding:1.1rem 1.2rem 1.2rem}
                .trk-list{list-style:none; margin:1.2rem 0 0; padding:0 0 0 .2rem; position:relative}
                .trk-list::before{content:""; position:absolute; left:17px; top:8px; bottom:8px; width:2px; background:linear-gradient(#f0c6d0,#cfe0d5)}
                .trk-list li{position:relative; padding:0 0 1.05rem 2.8rem}
                .trk-list li:last-child{padding-bottom:0}
                .trk-dot{position:absolute; left:0; top:0; width:36px; height:36px; border-radius:50%; display:grid; place-items:center;
                    background:#e4efe8; color:#3d5d4b; font-size:.95rem; border:2px solid #fff; box-shadow:0 2px 8px rgba(61,93,75,.15)}
                .trk-list li.is-now .trk-dot{background:linear-gradient(135deg,#c2577a,#a2405f); color:#fff; box-shadow:0 0 0 5px rgba(194,87,122,.18)}
                .trk-title{font-weight:700; color:#2f4a3b; line-height:1.2; padding-top:.15rem}
                .trk-list li.is-now .trk-title{color:#a2405f}
                .trk-note{font-size:.88rem; color:#5d544a; margin-top:.15rem}
                .trk-time{font-size:.78rem; color:#8a8078; margin-top:.1rem}
            </style>

            {{-- Daftar Item Paket (jika pesanan paket) --}}
            @if (isset($items) && count($items) > 0)
                <div class="mb-4">
                    <h6 class="fw-bold text-uppercase meta mb-2">Item Pesanan</h6>
                    <ul class="list-group">
                        @foreach ($items as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-4">
                                <span>{{ $item->name }}</span>
                                <span class="badge rounded-pill" style="background-color: var(--rose);">x{{ $item->qty }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Detail Buket Custom (hanya tampil jika pesanan custom) --}}
            @if ($req)
                <div class="mb-4">
                    <h6 class="fw-bold text-uppercase meta mb-2">Detail Buket Custom</h6>
                    <ul class="list-group">
                        <li class="list-group-item py-3 px-4"><strong>Jenis bunga:</strong> {{ $req->flower_type ?? '-' }}</li>
                        <li class="list-group-item py-3 px-4"><strong>Warna:</strong> {{ $req->color ?? '-' }}</li>
                        <li class="list-group-item py-3 px-4"><strong>Ukuran:</strong> {{ $req->size ?? '-' }}</li>
                        <li class="list-group-item py-3 px-4"><strong>Kertas:</strong> {{ $req->paper ?? '-' }}</li>
                        <li class="list-group-item py-3 px-4"><strong>Pita:</strong> {{ $req->ribbon ?? '-' }}</li>
                        <li class="list-group-item py-3 px-4"><strong>Tambahan:</strong> {{ $req->extras ? implode(', ', $req->extras) : '-' }}</li>
                    </ul>
                </div>
            @endif

            {{-- Informasi Pengambilan / Pengiriman & Harga --}}
            <div class="mb-4">
                <h6 class="fw-bold text-uppercase meta mb-2">Pengiriman & Pembayaran</h6>
                <ul class="list-group">
                    <li class="list-group-item py-3 px-4">
                        <strong>Metode:</strong> {{ $order->fulfillment === 'antar' ? 'Diantar' : 'Ambil di toko' }}
                    </li>
                    <li class="list-group-item py-3 px-4">
                        <strong>Jadwal:</strong> {{ $order->schedule_at ?? '-' }}
                    </li>
                    <li class="list-group-item py-3 px-4">
                        <strong>Alamat:</strong> {{ $order->address ?? '-' }}
                    </li>
                    <li class="list-group-item py-3 px-4">
                        <strong>Kartu ucapan:</strong> {{ $order->card_message ?? '-' }}
                    </li>
                    <li class="list-group-item py-3 px-4">
                        <strong>Catatan:</strong> {{ $order->notes ?? '-' }}
                    </li>
                    <li class="list-group-item py-3 px-4 d-flex justify-content-between align-items-center">
                        <strong>Harga akhir:</strong>
                        <span class="price fs-5">
                            {{ $order->price_confirmed
                                ? 'Rp ' . number_format($order->total, 0, ',', '.')
                                : 'Menunggu penetapan admin' }}
                        </span>
                    </li>
                </ul>
            </div>

            {{-- Gambar Referensi (jika ada) --}}
            @if ($req && $req->reference_image)
                <div class="mb-4">
                    <h6 class="fw-bold text-uppercase meta mb-2">Gambar Referensi</h6>
                    <img src="{{ asset('storage/' . $req->reference_image) }}" alt="Gambar referensi"
                         class="img-fluid rounded-3 border" style="max-width: 300px;">
                </div>
            @endif

            <div class="pt-2">
                <a href="{{ route('history.index') }}" class="btn btn-outline-saf">Kembali ke Riwayat Pesanan</a>
            </div>

        </div>
    </div>
</div>
@endsection