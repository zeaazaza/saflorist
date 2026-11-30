@extends('layouts.app')
@push('styles')<link rel="stylesheet" href="{{ asset('css/orders.css') }}">@endpush
@section('content')
<div class="fl-page">
  <div class="fl-hero pb-4"><h1 class="h3 mb-1">Pesanan Saya</h1><p class="mb-0 opacity-75">Lacak semua buket kamu di sini</p></div>
  <div class="container" style="max-width:720px;padding-bottom:2rem">
    <div class="fl-tabs mt-3" role="tablist">
      @foreach($tabs as $k => $t)
        <a class="fl-tab {{ $tab === (string)$k ? 'active' : '' }}" role="tab" href="{{ route('track.form', $k ? ['tab'=>$k] : []) }}">{{ $t[0] }} @if($counts[$k])<span class="n">{{ $counts[$k] }}</span>@endif</a>
      @endforeach
    </div>

    @forelse($orders as $i => $o)
      @php
        [$label,$icon,$cls] = \App\Services\OrderService::meta($o->status);
        $first = $o->items->first(); $more = $o->items->count() - 1;
        $last = $o->logs->sortByDesc('created_at')->first();
      @endphp
      <div class="fl-card hover fl-in mb-3 p-0 overflow-hidden" style="--i:{{ $i }}">
        <a href="{{ route('track.show',$o->code) }}" class="d-block text-decoration-none text-reset">
          <div class="d-flex justify-content-between align-items-center px-3 pt-3">
            <span class="fw-semibold small" style="color:var(--plum)"><i class="bi bi-shop"></i> Bloomora</span>
            <span class="fl-badge {{ $cls }}"><i class="bi {{ $icon }}"></i>{{ $label }}</span>
          </div>
          <div class="d-flex gap-3 px-3 py-3">
            <div class="flex-none d-grid place-items-center text-white rounded-3" style="width:64px;height:64px;background:var(--grad);display:grid;place-items:center;font-size:1.6rem;overflow:hidden">
              @if($first?->product?->image)<img src="{{ asset('storage/'.$first->product->image) }}" alt="" style="width:100%;height:100%;object-fit:cover">@else<i class="bi bi-flower1"></i>@endif
            </div>
            <div class="flex-fill">
              <div class="fw-semibold">{{ $first->product->name ?? 'Buket custom' }}</div>
              <div class="small text-muted">x{{ $first->qty ?? 1 }} @if($more>0) · +{{ $more }} produk lain @endif</div>
              <div class="small text-muted">{{ $o->code }}</div>
            </div>
            <div class="small text-end fw-semibold">Rp{{ number_format($first->price ?? $o->subtotal,0,',','.') }}</div>
          </div>
          @if($last)
          <div class="mx-3 mb-2 px-3 py-2 small rounded-3" style="background:#FBE9EF;color:var(--plum)">
            <i class="bi bi-truck"></i> {{ $last->note ?: $label }} · {{ $last->created_at->translatedFormat('d M, H:i') }}
          </div>
          @endif
          @if($o->substitute_status === 'menunggu')<div class="mx-3 mb-2"><span class="fl-badge warn"><i class="bi bi-flower2"></i> Ada usulan bunga pengganti</span></div>@endif
          <div class="px-3 pb-2 text-end small">Total pesanan: <b style="color:var(--rose);font-size:1.05rem">Rp{{ number_format($o->total,0,',','.') }}</b></div>
        </a>
        <div class="d-flex gap-2 px-3 pb-3">
          <a class="fl-btn wa flex-fill" target="_blank" rel="noopener" href="{{ \App\Services\OrderService::waToStore($o) }}"><i class="bi bi-whatsapp"></i> Chat</a>
          <a class="fl-btn flex-fill" href="{{ route('track.show',$o->code) }}"><i class="bi bi-geo-alt"></i> Lacak</a>
        </div>
      </div>
    @empty
      <div class="fl-card text-center py-5 fl-in"><i class="bi bi-flower3 fs-1" style="color:var(--rose)"></i><p class="mt-2 mb-0">Belum ada pesanan di tab ini.</p></div>
    @endforelse
    {{ $orders->links() }}
  </div>
</div>
@endsection
