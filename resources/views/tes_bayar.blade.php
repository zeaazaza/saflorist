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

            <div class="pay-summary mb-4 text-start">
                <div class="d-flex justify-content-between mb-2">
                    <span style="opacity:.8;">Order ID</span>
                    <span class="fw-bold">#{{ $orderId }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span style="opacity:.8;">Total bayar</span>
                    <span class="fw-bold font-serif fs-4" style="color:#fff;">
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