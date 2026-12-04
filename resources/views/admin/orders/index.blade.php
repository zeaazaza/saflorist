@extends('layouts.admin')
@section('content')
<link rel="stylesheet" href="{{ asset('css/orders.css') }}">
<div class="fl-page"><div class="fl-wrap">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h3 mb-0">Manajemen Pesanan</h1>
    <a href="{{ route('admin.orders.create') }}" class="fl-btn"><i class="bi bi-plus-lg"></i> Pesanan Manual</a>
  </div>
  @if(session('ok'))<div class="alert alert-success" role="status">{{ session('ok') }}</div>@endif

  <form class="mb-2"><input type="hidden" name="status" value="{{ request('status') }}">
    <input name="q" value="{{ request('q') }}" class="fl-input" placeholder="Cari kode atau nama pelanggan…" aria-label="Cari pesanan">
  </form>
  <div class="fl-tabs">
    <a class="fl-tab {{ request('status') ? '' : 'active' }}" href="{{ route('admin.orders.index') }}">Semua <span class="n">{{ $counts->sum() }}</span></a>
    @foreach(\App\Services\OrderService::STATUS as $k => [$label])
      <a class="fl-tab {{ request('status')===$k ? 'active' : '' }}" href="{{ route('admin.orders.index',['status'=>$k]) }}">{{ $k === 'menunggu_konfirmasi' ? 'Pesanan Baru' : $label }} <span class="n">{{ $counts[$k] ?? 0 }}</span></a>
    @endforeach
  </div>

  <div class="row g-3">
  @forelse($orders as $i => $o)
    <div class="col-12 col-md-6 col-xxl-4">
      <div class="fl-card hover fl-in h-100" style="--i:{{ $i }}">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <div><b class="fl-title">{{ $o->code }}</b><div class="small text-muted">{{ $o->user->name }} · {{ $o->created_at->diffForHumans() }}</div></div>
          @if($o->status === 'menunggu_konfirmasi')
      <span class="fl-badge warn"><i class="bi bi-bell"></i> Pesanan Baru</span>
    @else
      @include('orders.partials.badge',['status'=>$o->status])
    @endif
        </div>
        <div class="d-flex justify-content-between small mb-3">
          <span><i class="bi {{ $o->fulfillment==='antar' ? 'bi-truck' : 'bi-shop' }}"></i> {{ $o->schedule_at?->translatedFormat('d M, H:i') }}</span>
          <b>Rp{{ number_format($o->total,0,',','.') }}</b>
        </div>
        <div class="d-flex gap-2">
          <a class="fl-btn wa flex-fill" target="_blank" rel="noopener" href="{{ \App\Services\OrderService::waToCustomer($o) }}"><i class="bi bi-whatsapp"></i> WA</a>
          <a class="fl-btn flex-fill" href="{{ route('admin.orders.show',$o) }}">Kelola</a>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12"><div class="fl-card text-center py-5">Belum ada pesanan di tab ini.</div></div>
  @endforelse
  </div>
  <div class="mt-3">{{ $orders->links() }}</div>
</div></div>
@endsection
