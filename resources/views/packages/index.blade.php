<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Paket Contoh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1>Paket Contoh Buket</h1>

    <div class="mb-3">
        <a href="{{ route('custom.create') }}" class="btn btn-outline-primary">Buat Custom</a>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-primary">Riwayat Pesanan</a>
        <a href="{{ route('profile.show') }}" class="btn btn-outline-primary">Profil</a>

        @auth
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline-success">Masuk</a>
        @endauth
    </div>

    <div class="row">
    @forelse ($packages as $package)
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $package->name }}</h5>
                    <p class="card-text">{{ $package->description }}</p>
                    <p class="mb-1 text-muted">{{ $package->flower_type }} · {{ $package->size ?? '-' }}</p>
                    <p class="fw-bold">Rp {{ number_format($package->price, 0, ',', '.') }}</p>
                    <a href="{{ route('packages.show', $package) }}" class="btn btn-outline-primary">Detail</a>
                </div>
            </div>
        </div>
    @empty
        <p>Belum ada paket.</p>
    @endforelse
    </div>

    <a href="{{ route('custom.create') }}" class="btn btn-primary">Buat Buket Custom</a>
</div>
</body>
</html>