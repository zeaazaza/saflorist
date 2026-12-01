@extends('layouts.admin')
@push('styles')<link rel="stylesheet" href="{{ asset('css/orders.css') }}">@endpush
@section('content')
@php $next = \App\Services\OrderService::NEXT[$order->status] ?? []; @endphp
<div class="fl-page p-3 p-lg-4">
  <div class="fl-hero mx-0">
    <a href="{{ route('admin.orders.index') }}" class="text-white small text-decoration-none"><i class="bi bi-arrow-left"></i> Semua pesanan</a>
    <h1 class="h3 mt-1 mb-1">{{ $order->code }}</h1>
    <div class="opacity-75 mb-2">{{ $order->user->name }} · {{ $order->user->phone }}</div>
    @include('orders.partials.badge',['status'=>$order->status])
    @include('orders.partials.progress')
  </div>
  @if(session('ok'))<div class="alert alert-success mt-3" role="status">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger mt-3" role="alert">{{ $errors->first() }}</div>@endif

  <div class="row g-3 mt-1">
    <div class="col-lg-7">
      <div class="fl-card fl-in mb-3">
        <h2 class="h6 mb-3">Item pesanan</h2>
        @foreach($order->items as $it)
          <div class="d-flex justify-content-between small mb-1"><span>{{ $it->product->name ?? 'Buket custom' }} × {{ $it->qty }}</span><span>Rp{{ number_format($it->subtotal,0,',','.') }}</span></div>
        @endforeach
        <hr><div class="small text-muted">{{ $order->notes }} @if($order->card_message)<br><i class="bi bi-card-text"></i> {{ $order->card_message }}@endif</div>
        <div class="small mt-2"><i class="bi bi-calendar-event"></i> {{ $order->schedule_at?->translatedFormat('d M Y, H:i') }} · {{ $order->fulfillment === 'antar' ? $order->address : 'Ambil di toko' }}</div>
      </div>
      <div class="fl-card fl-in" style="--i:1"><h2 class="h6 mb-3">Riwayat status</h2>@include('orders.partials.timeline')</div>
    </div>

    <div class="col-lg-5">
      @if($next || !in_array($order->status,['selesai','dibatalkan']))
      <form method="POST" action="{{ route('admin.orders.status',$order) }}" class="fl-card fl-in mb-3" style="--i:1">@csrf @method('PATCH')
        <h2 class="h6 mb-2">Ubah status</h2>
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

      <form method="POST" action="{{ route('admin.orders.price',$order) }}" class="fl-card fl-in mb-3" style="--i:2">@csrf @method('PATCH')
        <h2 class="h6 mb-2">Harga & ongkir</h2>
        @if($order->order_type === 'custom')
          <label class="fl-label" for="subtotal">Harga final buket (Rp)</label>
          <input id="subtotal" type="number" min="0" name="subtotal" value="{{ $order->subtotal }}" class="fl-input mb-2">
        @endif
        <label class="fl-label" for="fee">Ongkir (Rp)</label>
        <input id="fee" type="number" min="0" name="shipping_fee" value="{{ $order->shipping_fee }}" class="fl-input mb-2">
        <div class="d-flex justify-content-between mb-2"><span>Total</span><b style="color:var(--rose)">Rp{{ number_format($order->total,0,',','.') }}</b></div>
        <button class="fl-btn ghost w-100">Simpan</button>
      </form>

      <form method="POST" action="{{ route('admin.orders.suggest',$order) }}" class="fl-sub fl-in mb-3" style="--i:3">@csrf @method('PATCH')
        <b><i class="bi bi-flower2"></i> Usul bunga pengganti</b>
        @if($order->substitute_status)<div class="small my-1">Status: <b>{{ $order->substitute_status }}</b> — {{ $order->substitute_note }}</div>@endif
        <textarea name="substitute_note" class="fl-input my-2" rows="2" maxlength="300" placeholder="Contoh: Mawar merah habis, diganti mawar pink" required></textarea>
        <button class="fl-btn w-100">Kirim usulan</button>
      </form>
    </div>
  </div>
  <div class="fl-dock"><a class="fl-btn wa" target="_blank" rel="noopener" href="{{ \App\Services\OrderService::waToCustomer($order) }}"><i class="bi bi-whatsapp"></i> Chat pelanggan</a></div>
</div>
@endsection
