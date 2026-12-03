@extends('layouts.saflorist')

@section('title', 'Pembayaran dan Pengambilan - Saflorist')
@section('heading', 'Checkout Pesanan')

@section('content')
<div class="row justify-content-center py-2">
    <div class="col-lg-8 col-md-10">
        <div class="card-saf p-4 p-md-5">

            <div class="mb-4">
                <h3 class="mb-1">Checkout Pesanan {{ $order->code ?? '#' . $order->id }}</h3>
                <p class="meta mb-0">
                    Lengkapi detail pengambilan atau pengiriman pesanan Anda untuk melanjutkan.
                </p>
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

            <form action="{{ route('checkout.store', $order) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="method" class="form-label fw-bold">Metode Pengambilan / Pengiriman</label>
                    <select name="fulfillment" id="method" class="form-select form-select-lg" style="font-size: 0.95rem;" required>
                        <option value="ambil" @selected(old('fulfillment', $order->fulfillment) == 'ambil')>Ambil di toko</option>
                        <option value="antar" @selected(old('fulfillment', $order->fulfillment) == 'antar')>Diantar</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="schedule_at" class="form-label fw-bold">Jadwal</label>
                    <input
                        type="datetime-local"
                        id="schedule_at"
                        name="schedule_at"
                        class="form-control form-control-lg"
                        style="font-size: 0.95rem;"
                        value="{{ old('schedule_at', optional($order->schedule_at)->format('Y-m-d\TH:i')) }}"
                        required
                    >
                </div>

                <div class="mb-3" id="address-box">
                    <label for="address" class="form-label fw-bold">Alamat Pengiriman</label>
                    <textarea
                        id="address"
                        name="address"
                        class="form-control"
                        rows="3"
                        placeholder="Masukkan alamat lengkap tujuan pengiriman..."
                    >{{ old('address', $order->address) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="payment_method" class="form-label fw-bold">Metode Pembayaran</label>
                    <select name="payment_method" id="payment_method" class="form-select form-select-lg" style="font-size: 0.95rem;" required>
                        <option value="" disabled @selected(!old('payment_method', $order->payment_method))>Pilih metode pembayaran</option>
                        <option value="mandiri" @selected(old('payment_method', $order->payment_method) == 'mandiri')>Mandiri</option>
                        <option value="qris" @selected(old('payment_method', $order->payment_method) == 'qris')>QRIS</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="notes" class="form-label fw-bold">Catatan (Opsional)</label>
                    <textarea
                        id="notes"
                        name="notes"
                        class="form-control"
                        rows="2"
                        placeholder="Contoh: titip ke resepsionis atau pesan kartu ucapan..."
                    >{{ old('notes', $order->notes) }}</textarea>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2">
                    <a
                        href="{{ $packageId ? route('packages.show', $packageId) : route('packages.index') }}"
                        class="btn py-2 px-4 fw-semibold"
                        style="background-color: #ffffff; color: #2f5d46; border: 1.5px solid #2f5d46;"
                    >
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-saf flex-grow-1 py-2">
                        Konfirmasi Pesanan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const methodSelect = document.getElementById('method');
    const addressBox = document.getElementById('address-box');

    function toggleAddress() {
        if (!methodSelect || !addressBox) return;
        addressBox.style.display = methodSelect.value === 'antar' ? 'block' : 'none';
    }

    methodSelect.addEventListener('change', toggleAddress);
    toggleAddress();
</script>
@endpush