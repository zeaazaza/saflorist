@extends('layouts.saflorist')
@section('title', $package->name)
@section('heading', $package->name)
@section('content')
<div class="card">
    <div class="card-body">
        <p class="meta">{{ $package->description }}</p>

        <ul class="list-group mb-3">
            <li class="list-group-item">Bunga: {{ $package->flower_type }}</li>
            <li class="list-group-item">Kertas: {{ $package->paper }}</li>
            <li class="list-group-item">Warna kertas: {{ $package->paper_color }}</li>
            <li class="list-group-item">Ukuran: {{ $package->size }}</li>
            <li class="list-group-item price">Harga: Rp {{ number_format($package->price, 0, ',', '.') }}</li>
        </ul>

        <a href="{{ route('packages.index') }}" class="btn btn-outline-rose">Kembali</a>
        <a href="{{ route('custom.create') }}" class="btn btn-rose">Custom dari paket ini</a>
    </div>
</div>
@endsection