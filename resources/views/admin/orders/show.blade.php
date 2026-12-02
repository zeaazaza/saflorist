@extends('layouts.admin')
@section('content')
<link rel="stylesheet" href="{{ asset('css/orders.css') }}">
@php $next = \App\Services\OrderService::NEXT[$order->status] ?? []; @endphp
<div class="fl-page"><div class="fl-wrap">
  <a href="{{ route('admin.orders.index') }}" class="fl-back"><i class="bi bi-arrow-left"></i> Semua pesanan</a>
  @if(session('ok'))<div class="alert alert-success" role="status">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif

  <div class="row g-4">
    <div class="col-lg-7 col-xl-8">
      <div class="fl-card accent fl-in mb-4">
        <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
          <div>
            <div class="fl-muted">Kode pesanan</div>
            <h1 class="fl-code">{{ $order->code }}</h1>
            <div class="fl-muted mt-1">{{ $order->user->name }} · {{ $order->user->phone }}</div>
            <div class="fl-muted">Dipesan {{ $order->created_at->translatedFormat('d M Y, H:i') }}</div>
          </div>
          @include('orders.partials.badge',['status'=>$order->status])
        </div>
        <hr class="fl-hr">
        <h2 class="fl-h">Riwayat status</h2>
        @include('orders.partials.timeline')
      </div>

      <div class="fl-card fl-in mb-4" style="--i:1">
        <h2 class="fl-h">Item pesanan</h2>
        @foreach($order->items as $it)
          <div class="fl-item">
            <div class="fl-thumb">@if($it->product?->image)<img src="{{ asset('storage/'.$it->product->image) }}" alt="">@else<i class="bi bi-flower1"></i>@endif</div>
            <div class="flex-fill"><div class="fw-semibold">{{ $it->product->name ?? 'Buket custom' }}</div><div class="fl-muted">{{ $it->qty }} × Rp{{ number_format($it->price,0,',','.') }}</div></div>
            <div class="fw-semibold">Rp{{ number_format($it->subtotal,0,',','.') }}</div>
          </div>
        @endforeach
        <hr class="fl-hr">
        <div class="fl-info"><span class="fl-ico"><i class="bi bi-calendar-event"></i></span><div><b>Jadwal</b>{{ $order->schedule_at?->translatedFormat('l, d M Y · H:i') }}</div></div>
        <div class="fl-info"><span class="fl-ico"><i class="bi {{ $order->fulfillment === 'antar' ? 'bi-truck' : 'bi-shop' }}"></i></span><div><b>{{ $order->fulfillment === 'antar' ? 'Diantar ke' : 'Ambil di toko' }}</b>{{ $order->fulfillment === 'antar' ? $order->address : 'Bloomora' }}</div></div>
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
          <label class="fl-label" for="subtotal">Harga final buket (Rp)</label>
          <input id="subtotal" type="number" min="0" name="subtotal" value="{{ $order->subtotal }}" class="fl-input mb-2">
        @endif
        <label class="fl-label" for="fee">Ongkir (Rp)</label>
        <input id="fee" type="number" min="0" name="shipping_fee" value="{{ $order->shipping_fee }}" class="fl-input mb-2">
        <div class="fl-line mb-2"><span>Total</span><span class="fl-total">Rp{{ number_format($order->total,0,',','.') }}</span></div>
        <button class="fl-btn ghost w-100">Simpan</button>
      </form>

      <form method="POST" action="{{ route('admin.orders.suggest',$order) }}" class="fl-sub fl-in mb-4" style="--i:3">@csrf @method('PATCH')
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
</div></div>
@endsection
