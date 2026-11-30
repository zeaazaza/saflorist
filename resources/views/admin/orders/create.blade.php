@extends('layouts.admin')
@push('styles')<link rel="stylesheet" href="{{ asset('css/orders.css') }}">@endpush
@section('content')
<div class="fl-page p-3 p-lg-4">
  <h1 class="h3 mb-3">Input Pesanan Manual</h1>
  @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
  <form method="POST" action="{{ route('admin.orders.store') }}" class="row g-3">@csrf
    <div class="col-lg-6"><div class="fl-card fl-in">
      <h2 class="h6 mb-3">Pelanggan</h2>
      <label class="fl-label" for="name">Nama</label><input id="name" name="name" class="fl-input mb-2" value="{{ old('name') }}" required>
      <label class="fl-label" for="phone">No. WhatsApp</label><input id="phone" name="phone" class="fl-input mb-2" value="{{ old('phone') }}" inputmode="tel" required>
      <label class="fl-label" for="notes">Catatan</label><textarea id="notes" name="notes" class="fl-input" rows="2">{{ old('notes') }}</textarea>
    </div></div>
    <div class="col-lg-6"><div class="fl-card fl-in" style="--i:1">
      <h2 class="h6 mb-3">Pengambilan</h2>
      <div class="d-flex gap-2 mb-2">
        <label class="fl-tab flex-fill justify-content-center"><input type="radio" name="fulfillment" value="ambil" checked hidden onchange="fl.f(this)"> <i class="bi bi-shop"></i> Ambil</label>
        <label class="fl-tab flex-fill justify-content-center"><input type="radio" name="fulfillment" value="antar" hidden onchange="fl.f(this)"> <i class="bi bi-truck"></i> Antar</label>
      </div>
      <label class="fl-label" for="sch">Jadwal</label><input id="sch" type="datetime-local" name="schedule_at" class="fl-input mb-2" value="{{ old('schedule_at') }}" required>
      <div id="antar" class="d-none">
        <label class="fl-label" for="addr">Alamat</label><textarea id="addr" name="address" class="fl-input mb-2" rows="2">{{ old('address') }}</textarea>
        <label class="fl-label" for="fee">Ongkir (Rp)</label><input id="fee" type="number" min="0" name="shipping_fee" class="fl-input" value="{{ old('shipping_fee',0) }}">
      </div>
    </div></div>
    <div class="col-12"><div class="fl-card fl-in" style="--i:2">
      <div class="d-flex justify-content-between mb-2"><h2 class="h6 mb-0">Produk</h2><button type="button" class="fl-btn ghost py-1" onclick="fl.add()"><i class="bi bi-plus"></i> Tambah</button></div>
      <div id="rows"></div>
    </div></div>
    <div class="col-12"><button class="fl-btn w-100">Simpan pesanan</button></div>
  </form>
</div>
<template id="tpl"><div class="d-flex gap-2 mb-2 fl-in">
  <select name="items[__i__][product_id]" class="fl-input" required aria-label="Produk">
    <option value="">Pilih produk…</option>
    @foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name }} — Rp{{ number_format($p->price,0,',','.') }}</option>@endforeach
  </select>
  <input type="number" min="1" value="1" name="items[__i__][qty]" class="fl-input" style="max-width:90px" aria-label="Jumlah">
  <button type="button" class="fl-btn ghost px-3" onclick="this.parentNode.remove()" aria-label="Hapus baris"><i class="bi bi-trash"></i></button>
</div></template>
<script>
const fl={n:0,
 add(){const h=document.getElementById('tpl').innerHTML.replaceAll('__i__',this.n++);document.getElementById('rows').insertAdjacentHTML('beforeend',h)},
 f(r){document.getElementById('antar').classList.toggle('d-none',r.value!=='antar');
   document.querySelectorAll('input[name=fulfillment]').forEach(x=>x.parentNode.classList.toggle('active',x.checked))}};
fl.add();fl.f(document.querySelector('input[name=fulfillment]:checked'));
</script>
@endsection
