@extends('layouts.app')
@push('styles')<link rel="stylesheet" href="{{ asset('css/orders.css') }}">@endpush
@section('content')
<div class="fl-page">
  <div class="fl-hero text-center pb-5"><i class="bi bi-flower3 fs-1"></i><h1 class="h3 mt-2">Belum ada pesanan</h1><p class="mb-0 opacity-75">Pesanan kamu akan muncul di sini.</p></div>
  <div class="container fl-pull text-center" style="max-width:520px">
    <div class="fl-card fl-in">
      @guest @if(Route::has('login'))<a class="fl-btn w-100" href="{{ route('login') }}">Masuk untuk melihat pesanan</a>@endif
      @else <a class="fl-btn w-100" href="/">Pilih buket</a> @endguest
    </div>
  </div>
</div>
@endsection
