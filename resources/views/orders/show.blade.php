@extends('layouts.saflorist')

@section('title', 'Detail Pesanan - Saflorist')
@section('heading', 'Detail Pesanan')

@section('content')
@php
    $req = $order->customRequest;
    $statusLabel = collect(\App\Services\OrderService::STATUS)->map(fn ($s) => $s[0])->all();
    $__b = [
        'warn' => 'bg-warning text-dark',
        'info' => 'bg-info text-dark',
        'ok' => 'bg-success',
        'done' => 'bg-success',
        'bad' => 'bg-danger'
    ];
    $statusBadge = collect(\App\Services\OrderService::STATUS)->map(fn ($s) => $__b[$s[2]] ?? 'bg-secondary')->all();

    $rawRef = $req?->reference_image;
    $refFile = $rawRef ? basename($rawRef) : null;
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

            {{-- Pelacakan Pesanan --}}
            @php
                $order->loadMissing('logs');
                $trkLogs = $order->logs->sortByDesc('id')->values();

                if ($trkLogs->isEmpty()) {
                    $trkLogs = collect([
                        (object) [
                            'status' => $order->status,
                            'note' => 'Pesanan dibuat',
                            'created_at' => $order->created_at
                        ]
                    ]);
                }
            @endphp

            <div class="trk mb-4">
                <h6 class="fw-bold text-uppercase meta mb-0">Pelacakan Pesanan</h6>

                <ol class="trk-list">
                    @foreach ($trkLogs as $i => $log)
                        <li class="{{ $i === 0 ? 'is-now' : '' }}">
                            <span class="trk-dot">
                                <i class="bi {{ $i === 0 ? 'bi-flower1' : 'bi-check-lg' }}"></i>
                            </span>

                            <div class="trk-title">
                                {{ \App\Services\OrderService::meta($log->status)[0] }}
                            </div>

                            @if (!empty($log->note))
                                <div class="trk-note">{{ $log->note }}</div>
                            @endif

                            <div class="trk-time">
                                {{ optional($log->created_at)->translatedFormat('d M Y, H:i') }}
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            <style>
                .trk {
                    background: linear-gradient(135deg,#fff7f9,#f3f8f4);
                    border: 1px solid rgba(194,87,122,.15);
                    border-radius: 20px;
                    padding: 1.1rem 1.2rem 1.2rem;
                }

                .trk-list {
                    list-style: none;
                    margin: 1.2rem 0 0;
                    padding: 0 0 0 .2rem;
                    position: relative;
                }

                .trk-list::before {
                    content: "";
                    position: absolute;
                    left: 17px;
                    top: 8px;
                    bottom: 8px;
                    width: 2px;
                    background: linear-gradient(#f0c6d0,#cfe0d5);
                }

                .trk-list li {
                    position: relative;
                    padding: 0 0 1.05rem 2.8rem;
                }

                .trk-list li:last-child {
                    padding-bottom: 0;
                }

                .trk-dot {
                    position: absolute;
                    left: 0;
                    top: 0;
                    width: 36px;
                    height: 36px;
                    border-radius: 50%;
                    display: grid;
                    place-items: center;
                    background: #e4efe8;
                    color: #3d5d4b;
                    font-size: .95rem;
                    border: 2px solid #fff;
                    box-shadow: 0 2px 8px rgba(61,93,75,.15);
                }

                .trk-list li.is-now .trk-dot {
                    background: linear-gradient(135deg,#c2577a,#a2405f);
                    color: #fff;
                    box-shadow: 0 0 0 5px rgba(194,87,122,.18);
                }

                .trk-title {
                    font-weight: 700;
                    color: #2f4a3b;
                    line-height: 1.2;
                    padding-top: .15rem;
                }

                .trk-list li.is-now .trk-title {
                    color: #a2405f;
                }

                .trk-note {
                    font-size: .88rem;
                    color: #5d544a;
                    margin-top: .15rem;
                }

                .trk-time {
                    font-size: .78rem;
                    color: #8a8078;
                    margin-top: .1rem;
                }

                /* Usulan bunga pengganti */
                .substitute-box {
                    background: linear-gradient(135deg,#fff1f3,#fff8ed);
                    border: 1px solid rgba(194,87,122,.2);
                    border-radius: 20px;
                    padding: 1.3rem;
                }

                .substitute-title {
                    color: #a2405f;
                    font-weight: 700;
                }

                .substitute-note {
                    background: #fff;
                    border-radius: 12px;
                    padding: 12px 15px;
                    border: 1px solid #f0d9df;
                    color: #51443f;
                }

                .btn-sub-accept {
                    background: #527b61;
                    color: #fff;
                    border: none;
                    border-radius: 12px;
                    padding: 11px;
                    font-weight: 600;
                }

                .btn-sub-accept:hover {
                    background: #3e644d;
                    color: #fff;
                }

                .btn-sub-reject {
                    background: #fff;
                    color: #b34459;
                    border: 1px solid #b34459;
                    border-radius: 12px;
                    padding: 11px;
                    font-weight: 600;
                }

                .btn-sub-reject:hover {
                    background: #b34459;
                    color: #fff;
                }
            </style>

            {{-- ========================================= --}}
            {{-- USULAN BUNGA PENGGANTI --}}
            {{-- ========================================= --}}

            @if ($order->substitute_status)

                <div class="substitute-box mb-4">

                    <h6 class="substitute-title mb-3">
                        <i class="bi bi-flower2 me-1"></i>
                        Usulan Bunga Pengganti
                    </h6>

                    <div class="mb-3">
                        <div class="small meta mb-1">Usulan dari admin:</div>

                        <div class="substitute-note">
                            {{ $order->substitute_note ?? '-' }}
                        </div>
                    </div>

                    {{-- Status Menunggu --}}
                    @if ($order->substitute_status === 'menunggu')

                        <div class="alert alert-warning mb-3">
                            <i class="bi bi-clock-history me-1"></i>
                            <strong>Menunggu konfirmasi Anda</strong>
                            <div class="small mt-1">
                                Silakan pilih apakah Anda menyetujui
                                atau menolak usulan bunga pengganti.
                            </div>
                        </div>

                        <form method="POST"
                              action="{{ route('orders.substitute', $order) }}"
                              onsubmit="return confirm('Apakah Anda yakin dengan pilihan ini?')">

                            @csrf
                            @method('PATCH')

                            <div class="row g-2">

                                <div class="col-6">
                                    <button type="submit"
                                            name="answer"
                                            value="disetujui"
                                            class="btn-sub-accept w-100">

                                        <i class="bi bi-check-circle me-1"></i>
                                        Setuju
                                    </button>
                                </div>

                                <div class="col-6">
                                    <button type="submit"
                                            name="answer"
                                            value="ditolak"
                                            class="btn-sub-reject w-100">

                                        <i class="bi bi-x-circle me-1"></i>
                                        Tolak
                                    </button>
                                </div>

                            </div>
                        </form>

                    {{-- Status Disetujui --}}
                    @elseif ($order->substitute_status === 'disetujui')

                        <div class="alert alert-success mb-0">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            <strong>Anda menyetujui usulan bunga pengganti.</strong>

                            <div class="small mt-1">
                                Admin dapat melanjutkan pesanan menggunakan
                                bunga pengganti yang telah disepakati.
                            </div>
                        </div>

                    {{-- Status Ditolak --}}
                    @elseif ($order->substitute_status === 'ditolak')

                        <div class="alert alert-danger mb-0">
                            <i class="bi bi-x-circle-fill me-1"></i>
                            <strong>Anda menolak usulan bunga pengganti.</strong>

                            <div class="small mt-1">
                                Silakan hubungi admin melalui WhatsApp
                                untuk membicarakan alternatif bunga lainnya.
                            </div>
                        </div>

                    @endif

                </div>

            @endif

            {{-- Daftar Item Paket --}}
            @if (isset($items) && count($items) > 0)

                <div class="mb-4">
                    <h6 class="fw-bold text-uppercase meta mb-2">
                        Item Pesanan
                    </h6>

                    <ul class="list-group">
                        @foreach ($items as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-4">
                                <span>{{ $item->name }}</span>

                                <span class="badge rounded-pill"
                                      style="background-color: var(--rose);">
                                    x{{ $item->qty }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>

            @endif

            {{-- Detail Buket Custom --}}
            @if ($req)

                <div class="mb-4">
                    <h6 class="fw-bold text-uppercase meta mb-2">
                        Detail Buket Custom
                    </h6>

                    <ul class="list-group">
                        <li class="list-group-item py-3 px-4">
                            <strong>Jenis bunga:</strong>
                            {{ $req->flower_type ?? '-' }}
                        </li>

                        <li class="list-group-item py-3 px-4">
                            <strong>Warna:</strong>
                            {{ $req->color ?? '-' }}
                        </li>

                        <li class="list-group-item py-3 px-4">
                            <strong>Ukuran:</strong>
                            {{ $req->size ?? '-' }}
                        </li>

                        <li class="list-group-item py-3 px-4">
                            <strong>Kertas:</strong>
                            {{ $req->paper ?? '-' }}
                        </li>

                        <li class="list-group-item py-3 px-4">
                            <strong>Pita:</strong>
                            {{ $req->ribbon ?? '-' }}
                        </li>

                        <li class="list-group-item py-3 px-4">
                            <strong>Tambahan:</strong>
                            {{ $req->extras ? implode(', ', $req->extras) : '-' }}
                        </li>
                    </ul>
                </div>

            @endif

            {{-- Pengiriman & Pembayaran --}}
            <div class="mb-4">
                <h6 class="fw-bold text-uppercase meta mb-2">
                    Pengiriman & Pembayaran
                </h6>

                <ul class="list-group">

                    <li class="list-group-item py-3 px-4">
                        <strong>Metode:</strong>
                        {{ $order->fulfillment === 'antar' ? 'Diantar' : 'Ambil di toko' }}
                    </li>

                    <li class="list-group-item py-3 px-4">
                        <strong>Jadwal:</strong>
                        {{ $order->schedule_at ?? '-' }}
                    </li>

                    <li class="list-group-item py-3 px-4">
                        <strong>Alamat:</strong>
                        {{ $order->address ?? '-' }}
                    </li>

                    <li class="list-group-item py-3 px-4">
                        <strong>Kartu ucapan:</strong>
                        {{ $order->card_message ?? '-' }}
                    </li>

                    <li class="list-group-item py-3 px-4">
                        <strong>Catatan:</strong>
                        {{ $order->notes ?? '-' }}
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

            {{-- Gambar Referensi --}}
            @if ($refFile)

                <div class="mb-4">
                    <h6 class="fw-bold text-uppercase meta mb-2">
                        Gambar Referensi
                    </h6>

                    <img src="{{ route('reference.image', ['filename' => $refFile]) }}"
                         alt="Gambar referensi"
                         class="img-fluid rounded-3 border"
                         style="max-width: 300px;">
                </div>

            @endif

            {{-- Ringkasan Pembayaran --}}
            @php
                $dpNominal = (int) ceil($order->total * 0.5);
                $dibayar   = (int) $order->paid_amount;
                $sisaBayar = max(0, (int) $order->total - $dibayar);
                $ditutup   = in_array($order->status, ['dibatalkan', 'selesai'], true);
                $perluDp   = $dibayar < $dpNominal;
                $rp        = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
            @endphp

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if ($order->price_confirmed && $dibayar > 0)

                <div class="mb-3 p-3 rounded-4"
                     style="background:#e4efe8; border:1px solid rgba(61,93,75,.15)">

                    <div class="d-flex justify-content-between">
                        <span class="meta">Total pesanan</span>
                        <strong>{{ $rp($order->total) }}</strong>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span class="meta">Sudah dibayar</span>
                        <strong>{{ $rp($dibayar) }}</strong>
                    </div>

                    @if ($order->status === 'dibatalkan')

                        <div class="mt-2 small fw-bold" style="color:#a2405f">
                            Pesanan dibatalkan. DP {{ $rp($dibayar) }} hangus.
                        </div>

                    @elseif ($sisaBayar > 0)

                        <div class="d-flex justify-content-between">
                            <span class="meta">Sisa pelunasan</span>
                            <strong style="color:#a2405f">
                                {{ $rp($sisaBayar) }}
                            </strong>
                        </div>

                    @endif

                </div>

            @endif

            {{-- Tombol Pembayaran --}}
            @if ($sisaBayar > 0 && ! $ditutup)

                <div class="d-flex align-items-center gap-3 flex-wrap mb-3 p-3 rounded-4"
                     style="background:#fde8ec; border:1px solid rgba(194,87,122,.2)">

                    <i class="bi bi-wallet2 fs-4" style="color:#c2577a"></i>

                    <div class="flex-grow-1">

                        <div class="fw-bold" style="color:#a2405f">
                            {{ $perluDp ? 'DP 50% belum dibayar' : 'Sisa pembayaran belum dilunasi' }}
                        </div>

                        @if ($order->price_confirmed)

                            <div class="small meta">
                                @if ($perluDp)
                                    Bayar DP {{ $rp($dpNominal - $dibayar) }} agar pesananmu bisa diproses.
                                @else
                                    Lunasi sisa {{ $rp($sisaBayar) }} sebelum pesanan diambil atau diantar.
                                @endif
                            </div>

                        @else

                            <div class="small meta">
                                Harga masih menunggu konfirmasi admin.
                                Tombol bayar akan muncul setelah harga ditetapkan.
                            </div>

                        @endif

                    </div>

                    @if ($order->price_confirmed)

                        <a href="{{ route('payment.show', $order) }}"
                           class="btn btn-saf px-4">

                            <i class="bi bi-credit-card-2-front me-1"></i>
                            {{ $perluDp ? 'Bayar DP' : 'Lunasi Sisa' }}

                        </a>

                    @endif

                </div>

            @endif

            {{-- Batalkan Pesanan --}}
            @unless ($ditutup)

                <form action="{{ route('orders.cancel', $order) }}"
                      method="POST"
                      class="mb-3"
                      onsubmit="return confirm('{{ $dibayar > 0 ? 'DP yang sudah dibayar akan HANGUS dan tidak dikembalikan. Yakin batalkan pesanan?' : 'Batalkan pesanan ini?' }}')">

                    @csrf

                    <button type="submit" class="btn btn-sm btn-outline-danger px-3">
                        <i class="bi bi-x-circle me-1"></i>
                        Batalkan Pesanan
                    </button>

                    @if ($dibayar > 0)
                        <span class="small ms-2" style="color:#a2405f">
                            DP hangus jika dibatalkan.
                        </span>
                    @endif

                </form>

            @endunless

            {{-- Tanya Admin --}}
            <div class="mb-3">

                <a class="wa-ask"
                   target="_blank"
                   rel="noopener"
                   href="{{ 'https://wa.me/' . preg_replace('/\D+/', '', (string) config('services.wa_admin', '6287822707628')) . '?text=' . rawurlencode('Halo admin Saflorist, saya mau bertanya tentang pesanan ' . $order->code . '.') }}">

                    <i class="bi bi-whatsapp"></i>
                    Tanya admin soal pesanan ini

                </a>

            </div>

            {{-- Kembali --}}
            <div class="pt-2">
                <a href="{{ route('history.index') }}"
                   class="btn btn-outline-saf">
                    Kembali ke Riwayat Pesanan
                </a>
            </div>

        </div>
    </div>
</div>

@endsection