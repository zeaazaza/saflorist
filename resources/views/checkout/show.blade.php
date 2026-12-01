@extends('layouts.pembayaran')
@section('title', 'Pembayaran dan Pengambilan')
@section('content')
<div class="card-saf">
    <h3 class="mb-4">Checkout Pesanan {{ $order->code }}</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

@section('title', 'Checkout - Saflorist')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7 col-md-9">
        <div class="card-saflorist p-4 p-md-5">

            <h2 class="mb-1">Checkout Pesanan #{{ $order->id }}</h2>
            <p class="text-muted mb-4" style="font-size: .9rem;">
                Lengkapi detail pesanan Anda untuk melanjutkan.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        <div class="mb-3">
            <label class="form-label">Metode Pengambilan</label>
            <select name="fulfillment" id="method" class="form-select" required>
                <option value="ambil" @selected(old('fulfillment') == 'ambil')>Ambil di toko</option>
                <option value="antar" @selected(old('fulfillment') == 'antar')>Diantar</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Jadwal</label>
            <input type="datetime-local" name="schedule_at" class="form-control"
                   value="{{ old('schedule_at') }}" required>
        </div>

        <div class="mb-3" id="address-box">
            <label class="form-label">Alamat Pengiriman</label>
            <textarea name="address" class="form-control" rows="3">{{ old('address') }}</textarea>
        </div>

            <form action="{{ route('checkout.store', $order) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Metode</label>
                    <select name="delivery_method" id="method" class="form-select" required>
                        <option value="pickup" @selected(old('delivery_method') == 'pickup')>Ambil di toko</option>
                        <option value="delivery" @selected(old('delivery_method') == 'delivery')>Diantar</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jadwal</label>
                    <input type="datetime-local" name="scheduled_at" class="form-control"
                           value="{{ old('scheduled_at') }}" required>
                </div>

                <div class="mb-3" id="address-box">
                    <label class="form-label">Alamat pengiriman</label>
                    <textarea name="address" class="form-control" rows="3">{{ old('address') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn btn-pay w-100">
                    Konfirmasi Pesanan <i class="fa-solid fa-arrow-right ms-1"></i>
                </button>
            </form>

        </div>
    </div>
        <button type="submit" class="btn btn-saf">Konfirmasi Pesanan</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const method = document.getElementById('method');
    const box = document.getElementById('address-box');
    function toggleAddress() {
        box.style.display = method.value === 'antar' ? 'block' : 'none';
    }
    method.addEventListener('change', toggleAddress);
    toggleAddress();
</script>
@endpush
@endsection
