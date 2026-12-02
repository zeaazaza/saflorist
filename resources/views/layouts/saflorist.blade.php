<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Saflorist')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root { --rose:#c9667a; --rose-dark:#b55468; --pink-soft:#fbe3e8; --green-dark:#2f4a3f; --muted:#7a6f72; }
        body { font-family:'Lato',sans-serif; background:linear-gradient(135deg,#fdf1f3,var(--pink-soft)); min-height:100vh; color:#3b3235; }
        h1,h2,h3,h5.card-title { font-family:'Playfair Display',serif; color:var(--green-dark); }
        .btn-rose { background:linear-gradient(180deg,#d46f83,var(--rose-dark)); color:#fff; border:0; font-weight:700; box-shadow:0 4px 12px rgba(201,102,122,.3); }
        .btn-rose:hover { color:#fff; filter:brightness(1.05); }
        .btn-outline-rose { border:1px solid var(--rose); color:var(--rose-dark); background:#fff; }
        .btn-outline-rose:hover { background:var(--rose); color:#fff; }
        .card { border:0; border-radius:16px; background:rgba(255,255,255,.92); box-shadow:0 6px 20px rgba(201,102,122,.12); }
        .price { color:var(--rose-dark); font-weight:700; }
        .meta { color:var(--muted); font-size:.9rem; }
        .form-control:focus,.form-select:focus { border-color:var(--rose); box-shadow:0 0 0 .2rem rgba(201,102,122,.2); }
        .form-check-input:checked { background-color:var(--rose); border-color:var(--rose); }
        .btn-saf { background: linear-gradient(135deg, #D36B7A 0%, #c25a69 100%); color: #fff; border: 0; border-radius: 10px; padding: 10px 22px; font-weight: 600; box-shadow: 0 4px 15px rgba(211,107,122,.3); transition: all .3s; }
        .btn-saf:hover { color: #fff; transform: translateY(-2px); }
        .btn-outline-saf { border: 1px solid #D36B7A; color: #D36B7A; border-radius: 10px; background: #fff; }
        .btn-outline-saf:hover { background: #D36B7A; color: #fff; }
        .card-saf { background: #fff; border: 0; border-radius: 16px; box-shadow: 0 6px 24px rgba(211,107,122,.15); }
    </style>
    @stack('head')
</head>
<body>
<div class="container py-4">
    <div class="d-flex align-items-center gap-3 mb-3">
        <img src="{{ asset('images/logo-saflorist.png') }}" alt="Saflorist" style="height:56px;border-radius:6px">
        <h1 class="mb-0">@yield('heading')</h1>
    </div>

    <div class="mb-4 d-flex flex-wrap gap-2">
        <a href="{{ route('packages.index') }}" class="btn btn-outline-rose">Paket</a>
        <a href="{{ route('custom.create') }}" class="btn btn-outline-rose">Buat Custom</a>
        <a href="{{ route('history.index') }}" class="btn btn-outline-rose">Riwayat Pesanan</a>
        <a href="{{ route('profile.show') }}" class="btn btn-outline-rose">Profil</a>
        @auth
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-rose">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-rose">Masuk</a>
        @endauth
    </div>

    @yield('content')
</div>
@stack('scripts')

<link rel="stylesheet" href="{{ asset('css/flower-curtain.css') }}">
<script src="{{ asset('js/flower-curtain.js') }}"></script>

</body>
</html>