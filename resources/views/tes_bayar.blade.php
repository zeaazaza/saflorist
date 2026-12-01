@extends('layouts.pembayaran')

@section('title', 'Pembayaran - Saflorist')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <div class="card-saflorist p-4 p-md-5 text-center">
            <h3 class="mb-1">Pembayaran</h3>
            <p class="text-muted mb-4" style="font-size: .9rem;">
                Selesaikan pembayaran untuk memproses pesanan bunga Anda.
            </p>

            <div class="bg-soft-pink rounded-3 p-3 mb-4 text-start">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Order ID</span>
                    <span class="fw-bold text-green">#{{ $orderId }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Total bayar</span>
                    <span class="fw-bold text-pink">
                        Rp {{ number_format($amount, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <button id="bayar" class="btn btn-pay w-100">
                Bayar Sekarang <i class="fa-solid fa-arrow-right ms-1"></i>
            </button>

            <p class="mt-3 mb-0 text-muted" style="font-size: .8rem;">
                <i class="fa-solid fa-lock text-pink"></i> Pembayaran aman
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    document.getElementById('bayar').onclick = function () {
        snap.pay('{{ $snapToken }}', {
            onSuccess: function (r) { alert('Berhasil'); console.log(r); },
            onPending: function (r) { alert('Menunggu pembayaran'); console.log(r); },
            onError: function (r) { alert('Gagal'); console.log(r); }
        });
    };
</script>
@endpush