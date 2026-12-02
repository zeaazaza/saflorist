@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="{{ asset('css/orders.css') }}">
<div class="fl-page"><div class="fl-wrap">
  <a href="{{ route('track.form') }}" class="fl-back"><i class="bi bi-arrow-left"></i> Pesanan saya</a>
  @if(session('ok'))<div class="alert alert-success" role="status">{{ session('ok') }}</div>@endif

  <div class="row g-4">
    <div class="col-lg-7 col-xl-8">
      @if($owner && $order->substitute_status === 'menunggu')
      <div class="fl-sub fl-in mb-4">
        <b><i class="bi bi-flower2"></i> Usulan bunga pengganti</b>
        <p class="my-2">{{ $order->substitute_note }}</p>
        <form method="POST" action="{{ route('orders.substitute',$order) }}" class="d-flex gap-2">@csrf @method('PATCH')
          <button name="answer" value="disetujui" class="fl-btn sage flex-fill">Setuju</button>
          <button name="answer" value="ditolak" class="fl-btn ghost flex-fill">Tolak</button>
        </form>
      </div>
      @endif

      <div class="fl-card accent fl-in">
        <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
          <div>
            <div class="fl-muted">Kode pesanan</div>
            <h1 class="fl-code">{{ $order->code }}</h1>
            <div class="fl-muted mt-1">Dipesan {{ $order->created_at->translatedFormat('d M Y, H:i') }}</div>
          </div>
          @include('orders.partials.badge',['status'=>$order->status])
        </div>
        <hr class="fl-hr">
        <h2 class="fl-h">Status pengiriman</h2>
        @include('orders.partials.timeline')
      </div>
    </div>

    <div class="col-lg-5 col-xl-4">
      @if($owner)
      <div class="fl-card fl-in mb-4" style="--i:1">
        <h2 class="fl-h">Rincian pesanan</h2>
        @foreach($order->items as $it)
          <div class="fl-item">
            <div class="fl-thumb">@if($it->product?->image)<img src="{{ asset('storage/'.$it->product->image) }}" alt="">@else<i class="bi bi-flower1"></i>@endif</div>
            <div class="flex-fill"><div class="fw-semibold">{{ $it->product->name ?? 'Buket custom' }}</div><div class="fl-muted">{{ $it->qty }} × Rp{{ number_format($it->price,0,',','.') }}</div></div>
            <div class="fw-semibold">Rp{{ number_format($it->subtotal,0,',','.') }}</div>
          </div>
        @endforeach
        <hr class="fl-hr">
        <div class="fl-line"><span>Subtotal</span><span>Rp{{ number_format($order->subtotal,0,',','.') }}</span></div>
        <div class="fl-line"><span>Ongkir</span><span>Rp{{ number_format($order->shipping_fee,0,',','.') }}</span></div>
        <div class="fl-line mt-1"><b>Total</b><span class="fl-total">Rp{{ number_format($order->total,0,',','.') }}</span></div>
      </div>

      <div class="fl-card fl-in mb-4" style="--i:2">
        <h2 class="fl-h">Pengambilan</h2>
        <div class="fl-info"><span class="fl-ico"><i class="bi bi-calendar-event"></i></span><div><b>Jadwal</b>{{ $order->schedule_at?->translatedFormat('l, d M Y · H:i') }}</div></div>
        <div class="fl-info"><span class="fl-ico"><i class="bi {{ $order->fulfillment === 'antar' ? 'bi-truck' : 'bi-shop' }}"></i></span><div><b>{{ $order->fulfillment === 'antar' ? 'Diantar ke' : 'Ambil di toko' }}</b>{{ $order->fulfillment === 'antar' ? $order->address : 'Bloomora' }}</div></div>
        @if($order->card_message)<div class="fl-info"><span class="fl-ico"><i class="bi bi-card-text"></i></span><div><b>Kartu ucapan</b>{{ $order->card_message }}</div></div>@endif
        @if($order->notes)<div class="fl-info"><span class="fl-ico"><i class="bi bi-chat-left-text"></i></span><div><b>Catatan</b>{{ $order->notes }}</div></div>@endif
      </div>
      @endif

      <div class="d-grid gap-2 fl-in" style="--i:3">
        <a class="fl-btn wa" target="_blank" rel="noopener" href="{{ \App\Services\OrderService::waToStore($order) }}"><i class="bi bi-whatsapp"></i> Chat Florist</a>
        <a class="fl-btn ghost" href="{{ route('track.form') }}">Semua pesanan</a>
      </div>
    </div>
  </div>

</div></div>
@endsection
