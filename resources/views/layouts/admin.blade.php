<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Saflorist</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* Palet disamakan dengan form login. Ubah warna di sini saja. */
        :root {
            --sf-bg: #FDF5F6; --sf-cream: #FDF5F6;
            --sf-pink: #D36B7A; --sf-pink-dark: #c25a69;
            --sf-pink-soft: #FCE8EB; --sf-pink-mid: #F5C8D0;
            --sf-green: #2C4C3B; --sf-green-soft: #D9E7DD;
            --sf-gold: #E9CF94; --sf-gold-soft: #F8EBC8; --sf-gold-dark: #b8915a;
            --sf-sage: #8fae93; --sf-sage-dark: #6f9275;
            --sf-text: #33302e; --sf-muted: #6c757d; --sf-border: #f0dfe2;
            --sf-font-heading: 'Playfair Display', serif;
            --sf-font-body: 'Lato', sans-serif;
            --bs-primary-rgb: 211,107,122; --bs-success-rgb: 44,76,59;
            --bs-danger-rgb: 194,90,105; --bs-warning-rgb: 233,207,148;
        }
        body { background: var(--sf-bg); color: var(--sf-text); font-family: var(--sf-font-body); }
        h1, h2, h3, h4, h5 { font-family: var(--sf-font-heading); font-weight: 700; }
        a { color: var(--sf-pink-dark); }
        a:hover { color: var(--sf-pink); }

        /* kerangka: sidebar + konten */
        .sf-shell { display: flex; min-height: 100vh; }
        .sf-main { flex: 1; min-width: 0; }
        .sf-content { padding: 28px clamp(16px, 3vw, 40px) 40px; }
        .sf-side { flex: 0 0 260px; width: 260px; background: var(--sf-green); color: #fff; padding: 26px 18px;
                   position: sticky; top: 0; height: 100vh; display: flex; flex-direction: column; overflow-y: auto; }
        .sf-brand { font-family: var(--sf-font-heading); font-size: 1.5rem; font-weight: 700; letter-spacing: .08em; margin-bottom: 28px; }
        .sf-brand small { display: block; font-family: var(--sf-font-body); font-size: .7rem; letter-spacing: .2em; text-transform: uppercase; opacity: .6; font-weight: 400; }
        .sf-label { font-size: .7rem; letter-spacing: .15em; text-transform: uppercase; opacity: .5; margin: 0 0 10px 12px; }
        .sf-nav a { display: flex; align-items: center; gap: 12px; color: rgba(255,255,255,.78); text-decoration: none; padding: 11px 14px;
                    border-radius: 12px; margin-bottom: 6px; font-weight: 700; font-size: .92rem; transition: .2s; }
        .sf-nav a:hover { background: rgba(255,255,255,.08); color: #fff; }
        .sf-nav a.active { background: var(--sf-pink); color: #fff; box-shadow: 0 6px 16px rgba(211,107,122,.35); }
        .sf-user { border-top: 1px solid rgba(255,255,255,.12); padding-top: 16px; }
        .sf-avatar { width: 38px; height: 38px; border-radius: 50%; background: var(--sf-pink-mid); color: var(--sf-green); display: grid; place-items: center; font-weight: 700; }
        .sf-logout { background: rgba(255,255,255,.1); color: #fff; border: 0; }
        .sf-logout:hover { background: rgba(255,255,255,.2); color: #fff; }
        .sf-top { display: none; align-items: center; gap: 10px; padding: 12px 16px; background: #fff; border-bottom: 1px solid var(--sf-border); }
        .sf-backdrop { display: none; }
        @media (max-width: 991.98px) {
            .sf-side { position: fixed; left: 0; top: 0; z-index: 1040; transform: translateX(-100%); transition: transform .25s; }
            .sf-side.open { transform: none; }
            .sf-side.open + .sf-backdrop { display: block; position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 1030; }
            .sf-top { display: flex; }
        }

        /* kartu, tabel, form */
        .card { border: 0; border-radius: 20px; background: #fff; box-shadow: 0 6px 24px rgba(44,76,59,.06); overflow: hidden; }
        .card-header { background: #fff; border-bottom: 1px solid var(--sf-border); font-weight: 700; padding: 16px 20px; }
        .table > :not(caption) > * > * { border-color: var(--sf-border); }
        .table-light { --bs-table-bg: var(--sf-pink-soft); --bs-table-color: var(--sf-text); }
        .table-hover > tbody > tr:hover > * { --bs-table-hover-bg: #fdf3f5; }
        .form-control, .form-select { border-radius: 10px; border-color: #e0e0e0; }
        .form-control:focus, .form-select:focus { border-color: var(--sf-pink); box-shadow: 0 0 0 .2rem rgba(211,107,122,.15); }
        .form-label { font-size: .85rem; font-weight: 700; }
        .badge { border-radius: 999px; font-weight: 700; padding: .45em .8em; }
        .alert { border-radius: 14px; border: 0; }

        /* tombol: disamakan dengan halaman Custom (.btn-saf) */
        .btn { border-radius: 10px; font-weight: 700; letter-spacing: .3px; white-space: nowrap; transition: all .25s; }
        .btn-primary { color: #fff; border: 0; background: linear-gradient(135deg, #D36B7A 0%, #c25a69 100%); box-shadow: 0 4px 15px rgba(211,107,122,.3); }
        .btn-primary:hover, .btn-primary:focus-visible, .btn-primary:active { color: #fff !important; border: 0; background: linear-gradient(135deg, #c25a69 0%, #b55a67 100%) !important; transform: translateY(-2px); }
        .btn-outline-primary { --bs-btn-color: var(--sf-pink); --bs-btn-border-color: var(--sf-pink); --bs-btn-bg: #fff;
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--sf-pink); --bs-btn-hover-border-color: var(--sf-pink);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: var(--sf-pink-dark); --bs-btn-active-border-color: var(--sf-pink-dark); }
        .btn-outline-success { --bs-btn-color: var(--sf-green); --bs-btn-border-color: var(--sf-green); --bs-btn-bg: #fff;
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--sf-green); --bs-btn-hover-border-color: var(--sf-green);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: var(--sf-green); --bs-btn-active-border-color: var(--sf-green); }
        .btn-secondary { --bs-btn-color: var(--sf-pink-dark); --bs-btn-bg: var(--sf-pink-soft); --bs-btn-border-color: var(--sf-pink-mid);
            --bs-btn-hover-color: var(--sf-pink-dark); --bs-btn-hover-bg: var(--sf-pink-mid); --bs-btn-hover-border-color: var(--sf-pink-mid);
            --bs-btn-active-color: var(--sf-pink-dark); --bs-btn-active-bg: var(--sf-pink-mid); --bs-btn-active-border-color: var(--sf-pink-mid); }
        .btn-warning { --bs-btn-bg: var(--sf-gold); --bs-btn-border-color: var(--sf-gold); --bs-btn-color: #5b4413;
            --bs-btn-hover-bg: var(--sf-gold-dark); --bs-btn-hover-border-color: var(--sf-gold-dark); --bs-btn-hover-color: #fff; }
        .btn-link { color: var(--sf-pink-dark); text-decoration: none; }
    </style>
    @stack('styles')
</head>
<body>
<div class="sf-shell">
    <aside class="sf-side" id="sfSide">
        <div class="sf-brand">SAFLORIST<small>Admin Panel</small></div>

        <div class="sf-label">Menu</div>
        <nav class="sf-nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a href="{{ route('admin.materials.index') }}" class="{{ request()->routeIs('admin.materials.*') ? 'active' : '' }}"><i class="bi bi-flower1"></i> Bahan</a>
            <a href="{{ route('admin.stock.index') }}" class="{{ request()->routeIs('admin.stock.*') ? 'active' : '' }}"><i class="bi bi-arrow-left-right"></i> Mutasi stok</a>
            @if (Route::has('admin.orders.index'))
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><i class="bi bi-bag-heart"></i> Pesanan</a>
            @endif
        </nav>

        <div class="sf-user mt-auto">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="sf-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                <div class="small lh-sm">
                    <div class="fw-bold">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div class="opacity-75">Administrator</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-sm w-100 sf-logout"><i class="bi bi-box-arrow-right"></i> Keluar</button>
            </form>
        </div>
    </aside>
    <div class="sf-backdrop" onclick="document.getElementById('sfSide').classList.remove('open')"></div>

    <div class="sf-main">
        <header class="sf-top">
            <button class="btn btn-sm" type="button" onclick="document.getElementById('sfSide').classList.add('open')"><i class="bi bi-list fs-4"></i></button>
            <span class="fw-bold" style="font-family: var(--sf-font-heading); letter-spacing: .08em">SAFLORIST</span>
        </header>

        <main class="sf-content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>