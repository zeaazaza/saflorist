@extends('layouts.app')
@push('styles')<link rel="stylesheet" href="{{ asset('css/orders.css') }}">@endpush
@section('content')
<div class="fl-page">
  <div class="fl-hero">
    <a href="{{ route('track.form') }}" class="text-white text-decoration-none small"><i class="bi bi-arrow-left"></i> Pesanan saya</a><br><small class="opacity-75">Kode pesanan</small>
    <h1 class="h3 mb-1">{{ $order->code }}</h1>
    @include('orders.partials.badge',['status'=>$order->status])
    @include('orders.partials.progress')
  </div>
  <div class="container fl-pull" style="max-width:720px">
    @if(session('ok'))<div class="alert alert-success" role="status">{{ session('ok') }}</div>@endif

    @if($owner && $order->substitute_status === 'menunggu')
    <div class="fl-sub fl-in mb-3">
      <b><i class="bi bi-flower2"></i> Usulan bunga pengganti</b>
      <p class="my-2">{{ $order->substitute_note }}</p>
      <form method="POST" action="{{ route('orders.substitute',$order) }}" class="d-flex gap-2">@csrf @method('PATCH')
        <button name="answer" value="disetujui" class="fl-btn sage flex-fill">Setuju</button>
        <button name="answer" value="ditolak" class="fl-btn ghost flex-fill">Tolak</button>
      </form>
    </div>
    @endif

    <div class="fl-card fl-in mb-3" style="--i:1">
      <h2 class="h6 mb-3">Status pengiriman</h2>
      @include('orders.partials.timeline')
    </div>

    @if($owner)
    <div class="fl-card fl-in mb-3" style="--i:2">
      <h2 class="h6 mb-3">Rincian</h2>
      @foreach($order->items as $it)
        <div class="d-flex justify-content-between small mb-1"><span>{{ $it->product->name ?? 'Buket custom' }} × {{ $it->qty }}</span><span>Rp{{ number_format($it->subtotal,0,',','.') }}</span></div>
      @endforeach
      <hr>
      <div class="d-flex justify-content-between small"><span>Subtotal</span><span>Rp{{ number_format($order->subtotal,0,',','.') }}</span></div>
      <div class="d-flex justify-content-between small"><span>Ongkir</span><span>Rp{{ number_format($order->shipping_fee,0,',','.') }}</span></div>
      <div class="d-flex justify-content-between fw-bold mt-1"><span>Total</span><span style="color:var(--rose)">Rp{{ number_format($order->total,0,',','.') }}</span></div>
      <hr>
      <div class="small"><i class="bi bi-calendar-event"></i> {{ $order->schedule_at?->translatedFormat('d M Y, H:i') }}<br>
      <i class="bi bi-geo-alt"></i> {{ $order->fulfillment === 'antar' ? $order->address : 'Ambil di toko' }}</div>
    </div>
    @endif
  </div>
  <div class="fl-dock container" style="max-width:720px">
    <a class="fl-btn wa" target="_blank" rel="noopener" href="{{ \App\Services\OrderService::waToStore($order) }}"><i class="bi bi-whatsapp"></i> Chat Florist</a>
    <a class="fl-btn ghost" href="{{ route('track.form') }}">Semua pesanan</a>
  </div>
</div>
@endsection

<!-- enter konflik -->