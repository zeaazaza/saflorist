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
                    <select name="fulfillment" id="method" class="form-select form-select-lg" required>
                        <option value="ambil" @selected(old('fulfillment') == 'ambil')>Ambil di toko</option>
                        <option value="antar" @selected(old('fulfillment') == 'antar')>Diantar</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="schedule_at" class="form-label fw-bold">Jadwal</label>
                    <input
                        type="datetime-local"
                        id="schedule_at"
                        name="schedule_at"
                        class="form-control form-control-lg"
                        value="{{ old('schedule_at') }}"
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
                    >{{ old('address') }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="notes" class="form-label fw-bold">Catatan (Opsional)</label>
                    <textarea
                        id="notes"
                        name="notes"
                        class="form-control"
                        rows="2"
                        placeholder="Contoh: titip ke resepsionis atau pesan kartu ucapan..."
                    >{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn btn-saf w-100 py-2">
                    Konfirmasi Pesanan
                </button>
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