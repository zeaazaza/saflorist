<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Saflorist')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --rose:#c9667a;
            --rose-dark:#b55468;
            --pink-soft:#fbe3e8;
            --green-dark:#2f4a3f;
            --sf-sage:#9ab89e;
            --sf-green:#2C4C3B;
            --muted:#7a6f72;
        }
        html {
            font-size: 13px;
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

        /* Header disamakan dengan /catalog */
        .header-saf-wrap {
            position: sticky;
            top: 10px;
            z-index: 1030;
            margin-bottom: 18px;
        }
        .header-saf {
            background: #e7f0e9;
            border: 1px solid #cfe0d3;
            border-radius: 16px;
            padding: 9px 20px;
            box-shadow: 0 6px 18px rgba(44, 76, 59, 0.08);
        }
        .header-brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: inherit;
        }
        .header-logo {
            height: 40px;
            width: 40px;
            object-fit: cover;
            border-radius: 10px;
            background: #fff;
            padding: 2px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        }
        .header-brand-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.08rem;
            letter-spacing: 0.14em;
            line-height: 1.05;
            color: #26382f;
            text-transform: uppercase;
        }
        .header-brand-sub {
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.2em;
            color: var(--rose-dark);
            text-transform: uppercase;
            margin-top: 3px;
        }
        .header-nav-pills {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .header-nav-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 17px;
            border-radius: 999px;
            border: 1px solid transparent;
            background: transparent;
            color: #35473d;
            font-size: 1rem;
            font-weight: 600;
            line-height: 1.25;
            text-decoration: none;
            transition: all 0.18s ease;
        }
        .header-nav-link i {
            font-size: 1.05rem;
        }
        .header-nav-link:hover {
            color: #23332a;
            background: rgba(255, 255, 255, 0.65);
        }
        .header-nav-divider {
            width: 1px;
            height: 22px;
            background: rgba(44, 76, 59, 0.18);
            margin: 0 4px;
        }
        .header-logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 17px;
            border-radius: 999px;
            border: 1px solid #d5e2d8;
            background: #f4f9f5;
            color: #35473d;
            font-size: 1rem;
            font-weight: 600;
            line-height: 1.25;
            cursor: pointer;
            transition: all 0.18s ease;
        }
        .header-logout-btn i {
            font-size: 1.05rem;
        }
        .header-logout-btn:hover {
            background: #fff;
            border-color: var(--rose);
            color: var(--rose-dark);
        }

        .btn-rose { background:linear-gradient(180deg,#d46f83,var(--rose-dark)); color:#fff; border:0; font-weight:700; box-shadow:0 4px 12px rgba(201,102,122,.3); }
        .btn-rose:hover { color:#fff; filter:brightness(1.05); }
        .btn-outline-rose { border:1px solid var(--rose); color:var(--rose-dark); background:#fff; }
        .btn-outline-rose:hover { background:var(--rose); color:#fff; }
        .card { border:0; border-radius:14px; background:rgba(255,255,255,.92); box-shadow:0 6px 20px rgba(201,102,122,.12); }
        .price { color:var(--rose-dark); font-weight:700; }
        .meta { color:var(--muted); font-size:.875rem; }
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
<div class="header-saf-wrap">
    <div class="container">
        <header class="header-saf">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <a href="{{ route('packages.index') }}" title="Ke Halaman Paket" class="header-brand">
                    <img src="{{ asset('images/logo-saflorist.png') }}" alt="Saflorist" class="header-logo">
                    <div>
                        <div class="header-brand-title">SAFLORIST</div>
                        <div class="header-brand-sub">PREMIUM FLOWERS</div>
                    </div>
                </a>

                <nav class="header-nav-pills">
                    @unless (request()->routeIs('packages.index', 'packages.show', 'checkout.*'))
                        <a href="{{ route('packages.index') }}" class="header-nav-link">
                            <i class="bi bi-box-seam"></i>
                            <span>Paket</span>
                        </a>
                    @endunless

                    @unless (request()->routeIs('packages.index', 'custom.*'))
                        <a href="{{ route('custom.create') }}" class="header-nav-link">
                            <i class="bi bi-pencil-square"></i>
                            <span>Buat Custom</span>
                        </a>
                    @endunless

                    @unless (request()->routeIs('history.index'))
                        <a href="{{ route('history.index') }}" class="header-nav-link">
                            <i class="bi bi-receipt"></i>
                            <span>Riwayat Pesanan</span>
                        </a>
                    @endunless

                    @unless (request()->routeIs('profile.show'))
                        <a href="{{ route('profile.show') }}" class="header-nav-link">
                            <i class="bi bi-person"></i>
                            <span>Profil</span>
                        </a>
                    @endunless

                    @auth
                        <span class="header-nav-divider" aria-hidden="true"></span>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline mb-0">
                            @csrf
                            <button type="submit" class="header-logout-btn">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="header-nav-link">
                            <i class="bi bi-box-arrow-in-right"></i>
                            <span>Masuk</span>
                        </a>
                    @endauth
                </nav>
            </div>
        </header>
    </div>
</div>

<main class="container pb-4">
    @yield('content')
</main>
@stack('scripts')
</body>
</html>