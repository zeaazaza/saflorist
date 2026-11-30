<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1>Checkout Pesanan #{{ $order->id }}</h1>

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

        <div class="mb-3">
            <label class="form-label">Catatan</label>
            <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Konfirmasi Pesanan</button>
    </form>
</div>

<script>
    const method = document.getElementById('method');
    const box = document.getElementById('address-box');
    function toggleAddress() {
        box.style.display = method.value === 'delivery' ? 'block' : 'none';
    }
    method.addEventListener('change', toggleAddress);
    toggleAddress();
</script>
</body>
</html>