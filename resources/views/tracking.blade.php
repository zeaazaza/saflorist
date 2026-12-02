<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#5B2A3C">
  <title>Lacak Pesanan · {{ config('florist.name') }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/orders.css') }}" rel="stylesheet">
  <link href="{{ asset('css/bg.css') }}" rel="stylesheet">
</head>
<body class="sp-body bg-bunga">
@php
  use App\Models\Order;

  // 5 tahap besar untuk stepper (urutan Shopee: dibuat → bayar → dikemas → dikirim → selesai)
  $groups = [
    ['Dikonfirmasi', 'bi-clipboard-check', ['menunggu_konfirmasi', 'dikonfirmasi']],
    ['Pembayaran',   'bi-wallet2',         ['menunggu_pembayaran', 'dp_diterima', 'lunas']],
    ['Dirangkai',    'bi-flower1',         ['diproses']],
    ['Siap',         'bi-truck',           ['siap']],
    ['Selesai',      'bi-stars',           ['selesai']],
  ];

  $ambil = $order && $order->fulfillment === 'ambil';
  $msg = [
    'menunggu_konfirmasi' => 'Pesananmu sudah kami terima. Menunggu konfirmasi dari toko.',
    'dikonfirmasi'        => 'Pesanan dikonfirmasi oleh toko.',
    'menunggu_pembayaran' => 'Menunggu pembayaran DP atau pelunasan dari pembeli.',
    'dp_diterima'         => 'Pembayaran DP telah diverifikasi oleh toko.',
    'lunas'               => 'Pembayaran lunas telah diverifikasi oleh toko.',
    'diproses'            => 'Florist sedang merangkai buketmu dengan bunga segar.',
    'siap'                => $ambil ? 'Pesanan sudah siap. Silakan ambil di toko sesuai jadwal.' : 'Pesanan sudah siap dan akan segera dikirim ke alamat tujuan.',
    'selesai'             => $ambil ? 'Pesanan telah diambil. Terima kasih sudah berbelanja!' : 'Pesanan telah sampai. Terima kasih sudah berbelanja!',
    'dibatalkan'          => 'Pesanan dibatalkan.',
  ];
  $title = [
    'menunggu_konfirmasi' => 'Menunggu konfirmasi toko',
    'dikonfirmasi'        => 'Pesanan dikonfirmasi',
    'menunggu_pembayaran' => 'Menunggu pembayaran',
    'dp_diterima'         => 'DP diterima',
    'lunas'               => 'Pembayaran lunas',
    'diproses'            => 'Buketmu sedang dirangkai',
    'siap'                => $ambil ? 'Siap diambil di toko' : 'Siap dikirim',
    'selesai'             => 'Pesanan selesai',
    'dibatalkan'          => 'Pesanan dibatalkan',
  ];

  if ($order) {
    $cancelled = $order->status === 'dibatalkan';
    $logs = $order->logs->values();
    // tahap aktif = tahap tertinggi yang pernah dicapai (juga berlaku bila dibatalkan)
    $reached = $logs->pluck('status')->push($order->status);
    $cur = -1;
    foreach ($groups as $gi => $g) { if ($reached->intersect($g[2])->isNotEmpty()) $cur = $gi; }
    $done = $order->status === 'selesai';
  }
@endphp

<header class="sp-bar">
  <a href="{{ $back ?? ($order ? route('tracking') : url('/')) }}" class="sp-back" aria-label="Kembali"><i class="bi bi-arrow-left"></i></a>
  <span class="sp-bar-title">Lacak Pesanan</span>
  <a class="sp-bar-brand" href="{{ app(\App\Services\OrderService::class)->csLink($order) }}" target="_blank" rel="noopener" aria-label="Chat CS lewat WhatsApp"><i class="bi bi-headset"></i></a>
</header>

<main class="sp-wrap">

  @unless ($order)
    {{-- Form pencarian --}}
    <section class="sp-card sp-search rv">
      <div class="sp-search-ic"><i class="bi bi-box-seam"></i></div>
      <h1>Lacak pesananmu</h1>
      <p>Masukkan kode pesanan yang dikirim lewat WhatsApp, mis. <b>FLR-20261129-001</b></p>
      <form method="get" action="{{ route('tracking') }}">
        <input name="kode" value="{{ $code }}" class="form-control form-control-lg text-center" placeholder="FLR-YYYYMMDD-001" aria-label="Kode pesanan" autocomplete="off" required>
        <button class="btn btn-rose w-100 mt-2"><i class="bi bi-search"></i> Lacak</button>
      </form>
      @if ($code)
        <div class="sp-notfound" role="alert"><i class="bi bi-exclamation-circle"></i> Kode <b>{{ $code }}</b> tidak ditemukan. Periksa lagi penulisannya.</div>
      @endif
    </section>
  @else

    {{-- Banner status --}}
    <section class="sp-hero {{ $cancelled ? 'cancel' : ($done ? 'done' : '') }} rv">
      <div class="sp-hero-t">{{ $title[$order->status] }}</div>
      <div class="sp-hero-s">
        @if ($cancelled) Hubungi penjual bila ada pertanyaan.
        @elseif ($done) Terima kasih sudah memesan di {{ config('florist.name') }}.
        @else
          {{ $ambil ? 'Jadwal ambil' : 'Jadwal kirim' }}:
          <b>{{ $order->schedule_at?->translatedFormat('d M Y, H:i') ?? 'segera dikonfirmasi' }}</b>
        @endif
      </div>
    </section>

    {{-- Stepper ikon --}}
    @unless ($cancelled)
    <section class="sp-card sp-steps rv" aria-label="Tahapan pesanan">
      @foreach ($groups as $gi => $g)
        @php $st = $gi < $cur || ($done && $gi <= $cur) ? 'done' : ($gi === $cur ? 'now' : 'todo'); @endphp
        <div class="sp-step {{ $st }}" style="--i:{{ $gi }}">
          <span class="sp-step-dot"><i class="bi {{ $st === 'done' ? 'bi-check-lg' : $g[1] }}"></i></span>
          <span class="sp-step-l">{{ $gi === 3 && !$ambil ? 'Dikirim' : ($gi === 3 ? 'Diambil' : $g[0]) }}</span>
        </div>
      @endforeach
      <i class="sp-steps-fill" style="--p:{{ $done ? 100 : ($cur / (count($groups) - 1)) * 100 }}"></i>
    </section>
    @endunless

    @foreach ($order->substitutions->where('status', 'menunggu') as $s)
      <section class="sub rv" role="status">
        <b><i class="bi bi-flower2"></i> Usulan bunga pengganti</b>
        <div class="mt-1"><s class="text-secondary">{{ $s->original }}</s> → <b>{{ $s->replacement }}</b>
          @if ($s->extra_price)<span class="small">({{ $s->extra_price > 0 ? '+' : '−' }}Rp {{ number_format(abs($s->extra_price), 0, ',', '.') }})</span>@endif</div>
        <div class="small">Balas lewat tombol Hubungi Penjual untuk menyetujui atau menolak.</div>
      </section>
    @endforeach

    {{-- Info pesanan --}}
    <section class="sp-card rv">
      <div class="sp-row">
        <div><div class="sp-k">Kode pesanan</div><div class="sp-code">{{ $order->code }}</div></div>
        <button class="sp-copy" data-copy="{{ $order->code }}"><i class="bi bi-clipboard"></i> Salin</button>
      </div>
      <div class="sp-row sp-meta">
        <div><div class="sp-k">Metode</div><b>{{ $ambil ? 'Ambil sendiri' : 'Diantar' }}</b></div>
        <div class="text-end"><div class="sp-k">Dipesan</div><b>{{ $order->created_at->translatedFormat('d M Y, H:i') }}</b></div>
      </div>
    </section>

    {{-- Info pengiriman: muncul setelah admin mengisi kurir --}}
    @php
      $cr = $order->courier ? config('florist.couriers')[$order->courier] ?? null : null;
      $trackUrl = $order->tracking_url ?: ($cr[1] ?? null);
    @endphp
    @if ($cr && !$ambil)
      <section class="sp-card sp-ship rv">
        <div class="sp-ship-ic"><i class="bi bi-truck"></i></div>
        <div class="flex-grow-1 min-w-0">
          <div class="sp-k">Dikirim lewat</div>
          <div class="fw-bold">{{ $cr[0] }}</div>
          @if ($order->tracking_number)<div class="sp-code small">{{ $order->tracking_number }}</div>@endif
        </div>
        <button class="btn btn-rose btn-sm" data-bs-toggle="offcanvas" data-bs-target="#shipSheet" aria-controls="shipSheet">
          Lacak pengiriman</button>
      </section>
    @endif

    {{-- Timeline gaya Shopee: terbaru di atas --}}
    <section class="sp-card rv">
      <h2 class="sp-h">Status pesanan</h2>
      <ol class="sp-tl">
        @foreach ($logs->reverse()->values() as $n => $l)
          @php
            $idx = $logs->count() - 1 - $n;                       // posisi asli (urut naik)
            $update = $idx > 0 && $logs[$idx - 1]->status === $l->status;
            $main = ($update && $l->note) ? $l->note : $msg[$l->status];
            $extra = (!$update && $l->note && $l->note !== 'Pesanan dibuat') ? $l->note : null;
          @endphp
          <li class="{{ $n === 0 ? ($cancelled ? 'cancel' : 'now') : '' }}" style="--i:{{ $n }}">
            <time class="sp-time"><b>{{ $l->created_at->translatedFormat('H:i') }}</b>{{ $l->created_at->translatedFormat('d M') }}</time>
            <span class="sp-pin"><i class="bi {{ $n === 0 ? ($cancelled ? 'bi-x-lg' : 'bi-check-lg') : '' }}"></i></span>
            <div class="sp-ev">
              <div class="sp-ev-t">{{ $n === 0 ? $title[$l->status] : ($update ? 'Pembaruan pesanan' : $title[$l->status]) }}</div>
              <div class="sp-ev-d">{{ $main }}</div>
              @if ($extra)<div class="sp-ev-n"><i class="bi bi-chat-left-text"></i> {{ $extra }}</div>@endif
            </div>
          </li>
        @endforeach
      </ol>
    </section>

    {{-- Ringkasan pesanan (collapse) --}}
    <section class="sp-card rv">
      <button class="sp-acc" data-bs-toggle="collapse" data-bs-target="#sumBox" aria-expanded="false" aria-controls="sumBox">
        <span><i class="bi bi-bag-heart"></i> Rincian pesanan</span><i class="bi bi-chevron-down sp-chev"></i>
      </button>
      <div id="sumBox" class="collapse">
        <div class="pt-3">
          @foreach ($order->items as $it)
            <div class="sum-line"><span>{{ $it->name }} <span class="text-secondary">× {{ $it->qty }}</span></span><span>Rp {{ number_format($it->subtotal, 0, ',', '.') }}</span></div>
          @endforeach
          <div class="sum-line"><span>Ongkir</span><span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
          <div class="sum-line total"><span>Total</span><span>Rp {{ number_format($order->total, 0, ',', '.') }}</span></div>
          <div class="sum-line"><span>Sisa bayar</span><b>Rp {{ number_format($order->remaining, 0, ',', '.') }}</b></div>
        </div>
      </div>
    </section>

    @if ($cr && !$ambil)
    {{-- Panel dari bawah setelah tombol "Lacak pengiriman" ditekan --}}
    <div class="offcanvas offcanvas-bottom sp-sheet" tabindex="-1" id="shipSheet" aria-labelledby="shipSheetT">
      <div class="sp-sheet-grip" aria-hidden="true"></div>
      <div class="offcanvas-body">
        <h2 id="shipSheetT" class="sp-h mb-3">Lacak pengiriman</h2>
        <div class="sp-sheet-box">
          <div class="sp-k">Kurir</div><div class="fw-bold mb-2">{{ $cr[0] }}</div>
          @if ($order->tracking_number)
            <div class="sp-k">Nomor resi</div>
            <div class="d-flex align-items-center justify-content-between gap-2">
              <span class="sp-code fs-5">{{ $order->tracking_number }}</span>
              <button class="sp-copy" data-copy="{{ $order->tracking_number }}"><i class="bi bi-clipboard"></i> Salin</button>
            </div>
          @else
            <div class="small text-secondary">Nomor resi belum diisi toko. Hubungi penjual untuk info terbaru.</div>
          @endif
        </div>

        @if ($trackUrl)
          <a href="{{ $trackUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-rose w-100 mt-3" @if($order->tracking_number) data-copy="{{ $order->tracking_number }}" @endif>
            <i class="bi bi-box-arrow-up-right"></i> Buka situs {{ $cr[0] }}</a>
          <p class="small text-secondary mt-2 mb-0">Nomor resi otomatis tersalin. Tempel di kolom pelacakan pada situs kurir.</p>
        @else
          <p class="small text-secondary mt-3 mb-2">Kurir ini tidak punya halaman lacak. Tanyakan posisi pesanan langsung ke penjual.</p>
        @endif
        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-wa w-100 mt-2"><i class="bi bi-whatsapp"></i> Tanya posisi kurir</a>
      </div>
    </div>
    @endif

    <div class="sp-spacer"></div>
    <nav class="sp-cta" aria-label="Hubungi penjual">
      <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-wa w-100"><i class="bi bi-whatsapp"></i> Hubungi Penjual</a>
    </nav>
  @endunless
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/orders.js') }}"></script>
</body>
</html>