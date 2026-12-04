@extends('layouts.saflorist')

@section('title', 'Pembayaran - Saflorist')
@section('heading', 'Pembayaran')

@section('content')
<div class="row justify-content-center py-2">
    <div class="col-lg-8 col-md-10">
        <div class="card-saf p-4 p-md-5">

            <div class="mb-4">
                <h3 class="mb-1">Pembayaran Pesanan {{ $orderId }}</h3>
                <p class="meta mb-0">
                    Selesaikan pembayaran untuk memproses pesanan bunga Anda.
                </p>
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between mb-2">
                    <span class="meta">Order ID</span>
                    <span class="fw-bold">#{{ $orderId }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="meta">Total bayar</span>
                    <span class="fw-bold fs-4">
                        Rp {{ number_format($amount, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <button id="bayar" class="btn btn-saf w-100 py-2">
                Bayar Sekarang
            </button>

            <p class="mt-3 mb-0 meta text-center">
                Pembayaran aman melalui Midtrans
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    const urlPesanan = "{{ route('orders.index') }}";

    document.getElementById('bayar').onclick = function () {
        snap.pay("{{ $snapToken }}", {
            onSuccess: function (r) { window.location.href = urlPesanan; },
            onPending: function (r) { window.location.href = urlPesanan; },
            onError: function (r) {
                alert('Pembayaran gagal, silakan coba lagi.');
                console.log(r);
            }
        });
    };
</script>
@endpush