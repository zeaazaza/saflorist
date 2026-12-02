@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="{{ asset('css/orders.css') }}">
<div class="fl-page">
  <div class="fl-wrap pb-0" style="padding-bottom:0"><div class="fl-hero"><h1 class="h3 mb-1">Pesanan Saya</h1><p class="mb-0">Lacak semua buket kamu di sini</p></div></div>
  <div class="fl-wrap" style="padding-top:0">
    <div class="fl-tabs mt-3" role="tablist">
      @foreach($tabs as $k => $t)
        <a class="fl-tab {{ $tab === (string)$k ? 'active' : '' }}" role="tab" href="{{ route('track.form', $k ? ['tab'=>$k] : []) }}">{{ $t[0] }} @if($counts[$k])<span class="n">{{ $counts[$k] }}</span>@endif</a>
      @endforeach
    </div>

    <div class="fl-grid">
    @forelse($orders as $i => $o)
      @php
        [$label,$icon,$cls] = \App\Services\OrderService::meta($o->status);
        $first = $o->items->first(); $more = $o->items->count() - 1;
        $last = $o->logs->sortByDesc('created_at')->first();
      @endphp
      <div class="fl-card hover fl-in p-0 overflow-hidden" style="--i:{{ $i }}">
        <a href="{{ route('track.show',$o->code) }}" class="d-block text-decoration-none text-reset">
          <div class="d-flex justify-content-end align-items-center px-3 pt-3 flex-wrap gap-2">
            <span class="fl-badge {{ $cls }}"><i class="bi {{ $icon }}"></i>{{ $label }}</span>
          </div>
          <div class="fl-body">
            <div class="fl-thumb lg">@if($first?->product?->image)<img src="{{ asset('storage/'.$first->product->image) }}" alt="">@else<i class="bi bi-flower1"></i>@endif</div>
            <div class="flex-fill">
              <div class="fw-bold">{{ $first->product->name ?? 'Buket custom' }}</div>
              <div class="fl-muted">x{{ $first->qty ?? 1 }} @if($more>0) · +{{ $more }} produk lain @endif</div>
              <div class="fl-muted">{{ $o->code }}</div>
            </div>
            <div class="fw-bold">Rp{{ number_format($first->price ?? $o->subtotal,0,',','.') }}</div>
          </div>
          @if($last)<div class="fl-strip"><i class="bi bi-truck"></i> {{ $last->note ?: $label }} · {{ $last->created_at->translatedFormat('d M, H:i') }}</div>@endif
          @if($o->substitute_status === 'menunggu')<div class="mx-3 mb-2"><span class="fl-badge warn"><i class="bi bi-flower2"></i> Ada usulan bunga pengganti</span></div>@endif
        </a>
        <div class="fl-foot">
          <div>Total pesanan: <b class="fl-total">Rp{{ number_format($o->total,0,',','.') }}</b></div>
          <div class="fl-actions">
            <a class="fl-btn wa" target="_blank" rel="noopener" href="{{ \App\Services\OrderService::waToStore($o) }}"><i class="bi bi-whatsapp"></i> Chat</a>
            <a class="fl-btn" href="{{ route('track.show',$o->code) }}"><i class="bi bi-geo-alt"></i> Lacak</a>
          </div>
        </div>
      </div>
    @empty
      <div class="fl-card fl-span text-center py-5 fl-in">
        <i class="bi bi-flower3 fs-1" style="color:var(--pink)"></i>
        <p class="mt-2 mb-3">Belum ada pesanan di sini.</p>
        @guest @if(Route::has('login'))<a class="fl-btn" href="{{ route('login') }}">Masuk untuk melihat pesanan</a>@endif
        @else <a class="fl-btn" href="/">Pilih buket</a> @endguest
      </div>
    @endforelse
    </div>
    {{ $orders->links() }}
  </div>
</div>
@endsection