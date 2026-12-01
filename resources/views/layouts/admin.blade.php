<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Saflorist</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Ubah warna & font di sini saja. Samakan dengan punya temanmu. */
        :root {
            --sf-cream: #fbf7ea;
            --sf-pink: #f2a7c3;
            --sf-pink-dark: #e07aa3;
            --sf-text: #3d3a36;
            --sf-muted: #8a8580;
            --sf-border: #eadfce;
            --sf-sage: #8fae93;
            --sf-sage-dark: #6f9275;
            --sf-gold: #d4b078;
            --sf-gold-dark: #b8915a;
            --sf-font-heading: 'Playfair Display', serif;
            --sf-font-body: 'Inter', sans-serif;
        }

        body { background: var(--sf-cream); color: var(--sf-text); font-family: var(--sf-font-body); }
        h1, h2, h3, h4, h5, .navbar-brand { font-family: var(--sf-font-heading); font-weight: 700; }
        a { color: var(--sf-pink-dark); }
        a:hover { color: var(--sf-pink); }

        /* navbar */
        .sf-navbar { background: #fff; border-bottom: 1px solid var(--sf-border); }
        .sf-navbar .navbar-brand { color: var(--sf-text); letter-spacing: .05em; }
        .sf-navbar .nav-link { color: var(--sf-muted); border-bottom: 2px solid transparent; }
        .sf-navbar .nav-link:hover { color: var(--sf-text); }
        .sf-navbar .nav-link.active { color: var(--sf-text); border-bottom-color: var(--sf-pink); }

        /* kartu & tabel */
        .card { border: 1px solid var(--sf-border); border-radius: 16px; background: #fff; box-shadow: 0 2px 12px rgba(120, 90, 60, .05); overflow: hidden; }
        .table > :not(caption) > * > * { border-color: var(--sf-border); }
        .table-light { --bs-table-bg: #fbf3e4; --bs-table-color: var(--sf-text); }
        .table-hover > tbody > tr:hover > * { --bs-table-hover-bg: #fdf6f9; }

        /* tombol */
        .btn { border-radius: 10px; font-weight: 500; white-space: nowrap; transition: background-color .15s, border-color .15s, color .15s, transform .1s; }
        .btn:active { transform: scale(.97); }

        /* pink (utama) */
        .btn-primary {
            --bs-btn-color: #fff; --bs-btn-bg: var(--sf-pink); --bs-btn-border-color: var(--sf-pink);
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--sf-pink-dark); --bs-btn-hover-border-color: var(--sf-pink-dark);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: var(--sf-pink-dark); --bs-btn-active-border-color: var(--sf-pink-dark);
        }
        .btn-outline-primary {
            --bs-btn-color: var(--sf-pink-dark); --bs-btn-border-color: var(--sf-pink);
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--sf-pink); --bs-btn-hover-border-color: var(--sf-pink);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: var(--sf-pink-dark); --bs-btn-active-border-color: var(--sf-pink-dark);
        }

        /* hijau sage (stok masuk) */
        .btn-outline-success {
            --bs-btn-color: var(--sf-sage-dark); --bs-btn-border-color: var(--sf-sage);
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--sf-sage); --bs-btn-hover-border-color: var(--sf-sage);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: var(--sf-sage-dark); --bs-btn-active-border-color: var(--sf-sage-dark);
        }

        /* emas lembut (opsional, belum dipakai) */
        .btn-outline-warning {
            --bs-btn-color: var(--sf-gold-dark); --bs-btn-border-color: var(--sf-gold);
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--sf-gold); --bs-btn-hover-border-color: var(--sf-gold);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: var(--sf-gold-dark); --bs-btn-active-border-color: var(--sf-gold-dark);
        }

        /* form */
        .form-control, .form-select { border-radius: 10px; border-color: var(--sf-border); background-color: #fffdf8; }
        .form-control:focus, .form-select:focus { border-color: var(--sf-pink); box-shadow: 0 0 0 .2rem rgba(242, 167, 195, .25); }
        .form-label { font-size: .85rem; font-weight: 500; }

        /* badge & alert lebih lembut */
        .badge { border-radius: 999px; font-weight: 500; padding: .45em .8em; }
        .alert { border-radius: 12px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-md sf-navbar">
    <div class="container">
        <a class="navbar-brand" href="#">SAFLORIST</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.materials.*') ? 'active' : '' }}" href="{{ route('admin.materials.index') }}">Bahan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.stock.*') ? 'active' : '' }}" href="{{ route('admin.stock.index') }}">Mutasi stok</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>