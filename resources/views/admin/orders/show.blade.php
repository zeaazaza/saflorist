@extends('layouts.admin')
@section('title', 'Pesanan ' . $order->code)
@section('content')
<link rel="stylesheet" href="{{ asset('css/orders.css') }}">
<link rel="stylesheet" href="{{ asset('css/orders-admin.css') }}">
@php
  $next = \App\Services\OrderService::NEXT[$order->status] ?? [];
  $sisa = $order->total - $order->paid_amount;
  $req = $order->customRequest;
  $refFile = $req?->reference_image ? basename($req->reference_image) : null;
@endphp
<div class="fl-page fl-admin p-3 p-lg-4">
  <div class="fl-hero mx-0">
    <a href="{{ route('admin.orders.index') }}" class="fl-back"><i class="bi bi-arrow-left"></i> Semua pesanan</a>
    <h1 class="h3 mt-1 mb-1">{{ $order->code }}</h1>
    <div class="fl-muted mb-2">{{ $order->user->name }} · {{ $order->user->phone }}</div>
    @include('orders.partials.badge', ['status' => $order->status])
    @include('orders.partials.progress')
  </div>
  @if(session('ok'))<div class="alert alert-success mt-3" role="status">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger mt-3" role="alert">{{ $errors->first() }}</div>@endif

  <div class="row g-4 mt-1">
    <div class="col-lg-7 col-xl-8">
      <div class="fl-card fl-in mb-4" style="--i:1">
        <h2 class="fl-h">Item pesanan</h2>
        @foreach($order->items as $it)
          <div class="fl-item">
            @php
                // Foto produk: cari di public/images/katalog (slug nama / slug produk), cadangan kolom products.image.
                // Hanya dipakai kalau filenya ada, jadi tidak ada gambar rusak.
                $itImg = null;
                $itProduct = $it->product;
                if ($itProduct) {
                    $itBases = array_unique(array_filter([
                        \Illuminate\Support\Str::slug($itProduct->name),
                        \Illuminate\Support\Str::slug(str_replace(["'", '’'], '', $itProduct->name)),
                        $itProduct->slug,
                    ]));
                    foreach ($itBases as $b) {
                        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                            if (is_file(public_path('images/katalog/' . $b . '.' . $ext))) {
                                $itImg = asset('images/katalog/' . $b . '.' . $ext);
                                break 2;
                            }
                        }
                    }
                    if (! $itImg && ! empty($itProduct->image)) {
                        $clean = ltrim($itProduct->image, '/');
                        $rel = \Illuminate\Support\Str::startsWith($clean, ['images/', 'storage/']) ? $clean : 'storage/' . $clean;
                        if (is_file(public_path($rel))) { $itImg = asset($rel); }
                    }
                }
            @endphp
            <div class="fl-thumb">@if($itImg)<img src="{{ $itImg }}" alt="{{ $it->product->name ?? '' }}">@else<i class="bi bi-flower1"></i>@endif</div>
            <div class="flex-fill"><div class="fw-semibold">{{ $it->product->name ?? 'Buket custom' }}</div><div class="fl-muted">{{ $it->qty }} × Rp{{ number_format($it->price,0,',','.') }}</div></div>
            <div class="fw-semibold">Rp{{ number_format($it->subtotal,0,',','.') }}</div>
          </div>
        @endforeach

        @if($req)
          <div class="mt-3 p-3 rounded-3 border bg-light-subtle">
            <div class="fw-semibold mb-2">Form pesanan custom pelanggan</div>
            <div class="row g-2 small">
              <div class="col-sm-6"><b>Jenis buket:</b> {{ $req->flower_type ?? '-' }}</div>
              <div class="col-sm-6"><b>Bunga:</b> {{ $req->flower ?? '-' }}</div>
              <div class="col-sm-6"><b>Warna bunga:</b> {{ $req->color ?? '-' }}</div>
              <div class="col-sm-6"><b>Warna pita satin:</b> {{ $req->satin_color ?? '-' }}</div>
              <div class="col-sm-6"><b>Ukuran:</b> {{ $req->size ?? '-' }}</div>
              <div class="col-sm-6"><b>Kertas:</b> {{ $req->paper ?? '-' }}</div>
              <div class="col-sm-6"><b>Pita:</b> {{ $req->ribbon ?? '-' }}</div>
              <div class="col-sm-6"><b>Tambahan:</b> {{ !empty($req->extras) ? implode(', ', (array) $req->extras) : '-' }}</div>
            </div>
          </div>
        @endif

        @if($refFile)
          <div class="mt-3">
            <div class="fw-semibold small mb-2">Gambar referensi</div>
            <img src="{{ route('reference.image', ['filename' => $refFile]) }}"
                 alt="Gambar referensi"
                 class="img-fluid rounded-3 border"
                 style="max-width: 280px;">
          </div>
        @endif

        <hr class="fl-hr">
        <div class="fl-info"><span class="fl-ico"><i class="bi bi-calendar-event"></i></span><div><b>Jadwal</b>{{ $order->schedule_at?->locale('id')->translatedFormat('l, d M Y · H:i') ?? '-' }}</div></div>
        <div class="fl-info"><span class="fl-ico"><i class="bi {{ $order->fulfillment === 'antar' ? 'bi-truck' : 'bi-shop' }}"></i></span><div><b>{{ $order->fulfillment === 'antar' ? 'Diantar ke' : 'Ambil di toko' }}</b>{{ $order->fulfillment === 'antar' ? $order->address : 'Saflorist Kediri' }}</div></div>
        @if($order->card_message)<div class="fl-info"><span class="fl-ico"><i class="bi bi-card-text"></i></span><div><b>Kartu ucapan</b>{{ $order->card_message }}</div></div>@endif
        @if($order->notes)<div class="fl-info"><span class="fl-ico"><i class="bi bi-chat-left-text"></i></span><div><b>Catatan</b>{{ $order->notes }}</div></div>@endif
      </div>
    </div>

    <div class="col-lg-5 col-xl-4">
      @if($next || !in_array($order->status,['selesai','dibatalkan']))
      <form method="POST" action="{{ route('admin.orders.status',$order) }}" class="fl-card fl-in mb-4" style="--i:1">@csrf @method('PATCH')
        <h2 class="fl-h">Ubah status</h2>
        <input name="note" class="fl-input mb-2" placeholder="Catatan untuk timeline (opsional)" maxlength="200">
        <div class="d-grid gap-2">
          @foreach($next as $s)
            <button name="status" value="{{ $s }}" class="fl-btn"><i class="bi {{ \App\Services\OrderService::meta($s)[1] }}"></i> {{ \App\Services\OrderService::meta($s)[0] }}</button>
          @endforeach
          @unless(in_array($order->status,['selesai','dibatalkan']))
            <button name="status" value="dibatalkan" class="fl-btn danger" onclick="return confirm('Batalkan pesanan ini?')">Batalkan pesanan</button>
          @endunless
        </div>
      </form>
      @endif

      <form method="POST" action="{{ route('admin.orders.price',$order) }}" class="fl-card fl-in mb-4" style="--i:2">@csrf @method('PATCH')
        <h2 class="fl-h">Harga &amp; ongkir</h2>
        @if($order->order_type === 'custom')
          <div class="small fl-muted mb-2">Harga buket tercatat di pesanan: <b>Rp{{ number_format($order->subtotal ?? 0,0,',','.') }}</b></div>
          <label class="fl-label" for="subtotal">Harga final buket (Rp)</label>
          <input id="subtotal" type="number" min="0" name="subtotal" value="{{ $order->subtotal }}" class="fl-input mb-2">
        @endif
        <label class="fl-label" for="fee">Ongkir (Rp)</label>
        <input id="fee" type="number" min="0" name="shipping_fee" value="{{ $order->shipping_fee }}" class="fl-input mb-2">
        <div class="fl-line mb-2"><span>Total</span><span class="fl-total">Rp{{ number_format($order->total,0,',','.') }}</span></div>
        <button class="fl-btn ghost w-100">Simpan</button>
      </form>

      <div class="fl-card fl-in mb-4" style="--i:2">
        <h2 class="fl-h">Pembayaran</h2>
        <div class="d-flex justify-content-between small mb-1"><span>Total</span><span>Rp{{ number_format($order->total,0,',','.') }}</span></div>
        <div class="d-flex justify-content-between small mb-1"><span>Sudah dibayar</span><span>Rp{{ number_format($order->paid_amount,0,',','.') }}</span></div>
        <div class="d-flex justify-content-between mb-2"><span>Sisa</span><b style="color:var(--pink-dark)">Rp{{ number_format(max($sisa,0),0,',','.') }}</b></div>
        <div class="small mb-2">Status: <b>{{ $order->payment_status }}</b></div>

        @php $metodeLabel = ['mandiri' => 'Mandiri', 'qris' => 'QRIS', 'midtrans' => 'Midtrans', 'tunai' => 'Tunai']; @endphp
        @foreach($order->payments as $p)
          <div class="d-flex justify-content-between small {{ $p->status === 'berhasil' ? '' : 'text-muted' }}">
            <span>
              {{ $metodeLabel[$p->method] ?? strtoupper($p->method) }} ·
              @if($p->status === 'berhasil') {{ $p->paid_at?->locale('id')->translatedFormat('d M, H:i') }}
              @elseif($p->status === 'pending') <em>menunggu pembayaran</em>
              @else <em>tidak selesai</em>
              @endif
            </span>
            <span @if($p->status === 'gagal') style="text-decoration:line-through" @endif>Rp{{ number_format($p->amount,0,',','.') }}</span>
          </div>
        @endforeach
        @if($order->payments->contains('status', 'pending'))
          <div class="small mt-2"><a href="{{ url()->current() }}"><i class="bi bi-arrow-repeat"></i> Cek status pembayaran online</a></div>
        @endif

        @if($sisa > 0 && $order->status !== 'dibatalkan')
        <form method="POST" action="{{ route('admin.orders.pay',$order) }}" class="mt-3">@csrf
          <label class="fl-label" for="method">Metode</label>
          <select id="method" name="method" class="fl-input mb-2">
            <option value="mandiri">Mandiri</option>
            <option value="qris">QRIS</option>
          </select>
          <label class="fl-label" for="amount">Nominal (Rp)</label>
          <input id="amount" type="number" min="1" max="{{ $sisa }}" name="amount" value="{{ $sisa }}" class="fl-input mb-2" required>
          <input name="note" class="fl-input mb-2" placeholder="Catatan (opsional)" maxlength="200">
          <button class="fl-btn w-100" onclick="return confirm('Catat pembayaran ini?')">Catat pembayaran</button>
        </form>
        @endif
      </div>

      <form method="POST" action="{{ route('admin.orders.suggest',$order) }}" class="fl-sub fl-in mb-3" style="--i:3">@csrf @method('PATCH')
        <b><i class="bi bi-flower2"></i> Usul bunga pengganti</b>
        @if($order->substitute_status)<div class="small my-1">Status: <b>{{ $order->substitute_status }}</b> — {{ $order->substitute_note }}</div>@endif
        <textarea name="substitute_note" class="fl-input my-2" rows="2" maxlength="300" placeholder="Contoh: Mawar merah habis, diganti mawar pink" required></textarea>
        <button class="fl-btn w-100">Kirim usulan</button>
      </form>

      <div class="d-grid gap-2 fl-in" style="--i:4">
        <a class="fl-btn wa" target="_blank" rel="noopener" href="{{ \App\Services\OrderService::waToCustomer($order) }}"><i class="bi bi-whatsapp"></i> Chat pelanggan</a>
        <a class="fl-btn ghost" href="{{ route('admin.orders.index') }}">Semua pesanan</a>
      </div>
    </div>
  </div>
</div>
@endsection