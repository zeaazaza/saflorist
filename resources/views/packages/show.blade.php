<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $package->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1>{{ $package->name }}</h1>
    <p>{{ $package->description }}</p>

    <ul class="list-group mb-3">
        <li class="list-group-item">Bunga: {{ $package->flower_type }}</li>
        <li class="list-group-item">Kertas: {{ $package->paper ?? '-' }}</li>
        <li class="list-group-item">Warna kertas: {{ $package->paper_color ?? '-' }}</li>
        <li class="list-group-item">Ukuran: {{ $package->size ?? '-' }}</li>
        <li class="list-group-item fw-bold">Harga: Rp {{ number_format($package->price, 0, ',', '.') }}</li>
    </ul>

    <a href="{{ route('packages.index') }}" class="btn btn-outline-secondary">Kembali</a>
    <a href="{{ route('custom.create') }}" class="btn btn-primary">Custom dari paket ini</a>
</div>
</body>
</html>