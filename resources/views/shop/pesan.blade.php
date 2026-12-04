@extends('layouts.saflorist')

@section('title', 'Pesan ' . $product->name . ' - Saflorist')
@section('heading', 'Pesan Buket')

@section('content')
@php
    $productImage = $product->image ?? $product->image_path;
    $productPrice = $product->price_start ?? $product->price;
@endphp

<div class="row justify-content-center py-2">
    <div class="col-lg-8 col-md-10">
        <div class="card-saf p-4 p-md-5">

            <div class="row g-4 align-items-center mb-4">
                <div class="col-sm-4">
                    <div class="ratio ratio-1x1 rounded-4 overflow-hidden d-flex align-items-center justify-content-center" style="background:#f3e6ea">
                        @if ($productImage)
                            <img src="{{ asset('storage/' . $productImage) }}" alt="{{ $product->name }}" style="object-fit:cover">
                        @else
                            <div class="d-flex align-items-center justify-content-center fs-1" style="color:#c2577a">
                                <i class="bi bi-{{ $product->category->icon ?? 'flower1' }}"></i>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-sm-8">
                    <h3 class="mb-1">{{ $product->name }}</h3>
                    <p class="meta mb-2">{{ $product->category->name ?? 'Buket' }}</p>
                    @if (! is_null($productPrice))
                        <div class="fs-4 fw-bold">Rp {{ number_format($productPrice, 0, ',', '.') }}</div>
                    @else
                        <div class="fw-bold">Harga dikonfirmasi admin setelah pesanan dibuat</div>
                    @endif
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('shop.order.store', ['product' => $product->slug]) }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label for="qty" class="form-label fw-bold">Jumlah</label>
                    <div class="input-group input-group-lg" style="max-width:220px">
                        <button type="button" class="btn btn-outline-secondary" id="qty-minus" aria-label="Kurangi">−</button>
                        <input type="number" name="qty" id="qty" class="form-control text-center"
                               value="{{ old('qty', 1) }}" min="1" max="99" required>
                        <button type="button" class="btn btn-outline-secondary" id="qty-plus" aria-label="Tambah">+</button>
                    </div>
                </div>

                @if (! is_null($productPrice))
                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-4">
                        <span class="fw-bold">Total</span>
                        <span class="fs-4 fw-bold" id="total-text">Rp {{ number_format($productPrice, 0, ',', '.') }}</span>
                    </div>
                @endif

                <button type="submit" class="btn btn-saf w-100 py-2">Lanjut ke Pembayaran</button>
                <a href="{{ route('shop.catalog') }}" class="d-block text-center mt-3 small">Kembali ke katalog</a>
            </form>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var qty = document.getElementById('qty');
        var total = document.getElementById('total-text');
        var price = {{ is_null($productPrice) ? 'null' : (int) $productPrice }};

        function clamp(v) { v = parseInt(v, 10); if (isNaN(v) || v < 1) v = 1; return v > 99 ? 99 : v; }
        function render() {
            qty.value = clamp(qty.value);
            if (total && price !== null) {
                total.textContent = 'Rp ' + (price * qty.value).toLocaleString('id-ID');
            }
        }

        document.getElementById('qty-minus').addEventListener('click', function () { qty.value = clamp(qty.value) - 1; render(); });
        document.getElementById('qty-plus').addEventListener('click', function () { qty.value = clamp(qty.value) + 1; render(); });
        qty.addEventListener('input', render);
        render();
    })();
</script>
@endpush