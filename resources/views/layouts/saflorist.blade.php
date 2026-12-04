<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Saflorist')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --rose:#c9667a;
            --rose-dark:#b55468;
            --pink-soft:#fbe3e8;
            --green-dark:#2f4a3f;
            --sf-sage:#8fae93;
            --sf-green:#2C4C3B;
            --muted:#7a6f72;
        }
        html {
            font-size: 14px;
        }
        body {
            font-family:'Lato',sans-serif;
            background:linear-gradient(135deg,#fdf1f3,var(--pink-soft));
            min-height:100vh;
            color:#3b3235;
        }
        h1,h2,h3,h5.card-title {
            font-family:'Playfair Display',serif;
            color:var(--green-dark);
        }

        /* sticky Header berwarna hijau */
        .header-saf {
            background-color: var(--sf-green);
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 4px 16px rgba(25, 45, 37, 0.22);
            padding: 8px 0;
            margin-bottom: 18px;
        }
        .header-logo {
            height: 50px;
            width: auto;
            border-radius: 8px;
            background: #fff;
            padding: 4px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }
        .header-heading {
            font-family: 'Playfair Display', serif;
            color: #ffffff;
            font-size: 1.6rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 0;
        }
        .header-saf .btn {
            padding: 5px 12px;
            font-size: 0.875rem;
        }
        .header-saf .btn-outline-rose {
            border-color: rgba(255, 255, 255, 0.85);
            color: var(--sf-green);
            background: rgba(255, 255, 255, 0.96);
            font-weight: 600;
        }
        .header-saf .btn-outline-rose:hover {
            background: #ffffff;
            border-color: #ffffff;
            color: var(--sf-green);
            transform: translateY(-1px);
        }

        .btn-rose { background:linear-gradient(180deg,#d46f83,var(--rose-dark)); color:#fff; border:0; font-weight:700; box-shadow:0 4px 12px rgba(201,102,122,.3); }
        .btn-rose:hover { color:#fff; filter:brightness(1.05); }
        .btn-outline-rose { border:1px solid var(--rose); color:var(--rose-dark); background:#fff; }
        .btn-outline-rose:hover { background:var(--rose); color:#fff; }
        .card { border:0; border-radius:14px; background:rgba(255,255,255,.92); box-shadow:0 6px 20px rgba(201,102,122,.12); }
        .price { color:var(--rose-dark); font-weight:700; }
        .meta { color:var(--muted); font-size:.9rem; }
        .form-control:focus,.form-select:focus { border-color:var(--rose); box-shadow:0 0 0 .2rem rgba(201,102,122,.2); }
        .form-check-input:checked { background-color:var(--rose); border-color:var(--rose); }
        .btn-saf { background: linear-gradient(135deg, #D36B7A 0%, #c25a69 100%); color: #fff; border: 0; border-radius: 9px; padding: 8px 18px; font-weight: 600; box-shadow: 0 4px 15px rgba(211,107,122,.3); transition: all .3s; }
        .btn-saf:hover { color: #fff; transform: translateY(-2px); }
        .btn-outline-saf { border: 1px solid #D36B7A; color: #D36B7A; border-radius: 9px; background: #fff; }
        .btn-outline-saf:hover { background: #D36B7A; color: #fff; }
        .card-saf { background: #fff; border: 0; border-radius: 14px; box-shadow: 0 6px 24px rgba(211,107,122,.15); }
    </style>
    @stack('head')
</head>
<body>
<header class="header-saf">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('packages.index') }}" title="Ke Halaman Paket" class="d-inline-flex align-items-center text-decoration-none">
                    <img src="{{ asset('images/logo-saflorist.png') }}" alt="Saflorist" class="header-logo">
                </a>
                @hasSection('heading')
                    <h1 class="header-heading">@yield('heading')</h1>
                @endif
            </div>

            <nav class="d-flex flex-wrap align-items-center gap-2">
                @unless (request()->routeIs('packages.index', 'packages.show', 'checkout.*'))
                    <a href="{{ route('packages.index') }}" class="btn btn-outline-rose">Paket</a>
                @endunless

                @unless (request()->routeIs('history.index'))
                    <a href="{{ route('history.index') }}" class="btn btn-outline-rose">Riwayat Pesanan</a>
                @endunless

                @unless (request()->routeIs('profile.show'))
                    <a href="{{ route('profile.show') }}" class="btn btn-outline-rose">Profil</a>
                @endunless

                @auth
                    <form action="{{ route('logout') }}" method="POST" class="d-inline mb-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-rose">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-rose">Masuk</a>
                @endauth
            </nav>
        </div>
    </div>
</header>

<main class="container pb-4">
    @yield('content')
</main>
@stack('scripts')

<link rel="stylesheet" href="{{ asset('css/flower-curtain.css') }}">
<script src="{{ asset('js/flower-curtain.js') }}"></script>

</body>
</html>