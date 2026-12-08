<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Saflorist')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green:#2f5240;
            --rose:#c2577a;
            --rose-dark:#a2405f;
            --plum:#4a3b2f;
            --pink-soft:#fbe3e8;
            --green-dark:#2f4a3f;
            --sf-sage:#8fae93;
            --sf-green:#2C4C3B;
            --sage:#cfe0d5;
            --sage-light:#e4efe8;
            --sage-ink:#3d5d4b;
            --muted:#7a6f72;
        }
        * { box-sizing: border-box; }
        html {
            font-size: 14px;
        }
        body {
            margin:0;
            font-family:'Lato',sans-serif;
            color:#3b3235;
            min-height:100vh;
            background:
                linear-gradient(rgba(255,255,255,.22), rgba(255,255,255,.22)),
                url("{{ asset('images/bgPelanggan.jpg') }}") center/cover fixed no-repeat,
                #e9d9d9 !important;
            position:relative;
            overflow-x:hidden;
        }
        h1,h2,h3,h5.card-title {
            font-family:'Playfair Display',serif;
            color:var(--green-dark);
        }

        /* ===== DAUN JATUH ===== */
        #leaves {
            position:fixed;
            inset:0;
            overflow:hidden;
            pointer-events:none;
            z-index:0;
        }
        .leaf {
            position:absolute;
            top:-60px;
            opacity:0;
            background:linear-gradient(135deg,#5f9b6e,#2f6b47);
            border-radius:0 100% 0 100%;
            box-shadow:inset -2px -2px 4px rgba(0,0,0,.12);
            animation-name:fall, sway;
            animation-timing-function:linear, ease-in-out;
            animation-iteration-count:infinite, infinite;
        }
        .leaf::after {
            content:"";
            position:absolute;
            left:10%;
            top:48%;
            width:80%;
            height:1px;
            background:rgba(255,255,255,.35);
            transform:rotate(-45deg);
            transform-origin:left center;
        }
        @keyframes fall {
            0% { transform:translateY(-10vh) rotate(0deg); opacity:0; }
            10% { opacity:.85; }
            90% { opacity:.85; }
            100% { transform:translateY(112vh) rotate(540deg); opacity:0; }
        }
        @keyframes sway {
            0%,100% { margin-left:-30px; }
            50% { margin-left:30px; }
        }
        @media (prefers-reduced-motion: reduce) {
            #leaves { display:none; }
        }

        /* ===== NAVBAR (melayang, hijau sage lembut) ===== */
        .topbar {
            position:sticky;
            top:10px;
            z-index:1030;
            margin-top:10px;
            margin-bottom:18px;
            padding:0 12px;
        }
        .topbar .inner {
            max-width:1300px;
            margin:0 auto;
            padding:.5rem .6rem .5rem .55rem;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:1rem;
            background:linear-gradient(120deg, rgba(228,239,232,.94), rgba(207,224,213,.94));
            -webkit-backdrop-filter:blur(14px) saturate(150%);
            backdrop-filter:blur(14px) saturate(150%);
            border:1px solid rgba(255,255,255,.8);
            border-radius:22px;
            box-shadow:0 10px 28px rgba(61,93,75,.16), inset 0 1px 0 rgba(255,255,255,.75);
        }

        .brand {
            display:flex;
            align-items:center;
            gap:.75rem;
            text-decoration:none;
            min-width:0;
        }
        .brand-logo {
            width:48px;
            height:48px;
            flex:none;
            border-radius:15px;
            overflow:hidden;
            background:#fff;
            box-shadow:0 0 0 2px rgba(255,255,255,.9), 0 4px 12px rgba(61,93,75,.18);
        }
        .brand-logo img {
            width:100%;
            height:100%;
            object-fit:contain;
            display:block;
            padding:2px;
        }
        .brand-text {
            display:flex;
            flex-direction:column;
            line-height:1;
        }
        .brand-name {
            font-family:'Playfair Display',serif;
            font-weight:700;
            font-size:1.4rem;
            letter-spacing:.06em;
            color:#2f4a3b;
            text-transform:uppercase;
        }
        .brand-tag {
            font-size:.58rem;
            letter-spacing:.34em;
            color:var(--rose);
            margin-top:5px;
            font-weight:700;
            text-transform:uppercase;
        }

        .nav-links {
            display:flex;
            align-items:center;
            gap:.2rem;
        }
        .nav-sep {
            width:1px;
            height:22px;
            background:rgba(61,93,75,.22);
            margin:0 .45rem;
        }
        .nav-btn {
            display:inline-flex;
            align-items:center;
            gap:.45rem;
            border:0;
            background:transparent;
            color:var(--sage-ink);
            border-radius:999px;
            padding:.5rem .95rem;
            font-size:.86rem;
            font-weight:700;
            text-decoration:none;
            cursor:pointer;
            transition:background .2s, color .2s, transform .2s, box-shadow .2s;
            white-space:nowrap;
        }
        .nav-btn i {
            font-size:1rem;
            line-height:1;
        }
        .nav-btn:hover {
            background:rgba(255,255,255,.75);
            color:var(--rose-dark);
            transform:translateY(-1px);
        }
        .nav-btn.active {
            background:linear-gradient(135deg,var(--rose),var(--rose-dark));
            color:#fff;
            box-shadow:0 6px 14px rgba(162,64,95,.28);
        }
        .nav-btn.logout {
            background:rgba(255,255,255,.65);
            border:1px solid rgba(61,93,75,.2);
        }
        .nav-btn.logout:hover {
            background:#fff;
        }

        .menu-toggle {
            display:none;
            width:44px;
            height:44px;
            border:0;
            border-radius:14px;
            cursor:pointer;
            background:rgba(255,255,255,.7);
            color:var(--sage-ink);
            font-size:1.5rem;
            line-height:1;
        }

        @media (max-width: 1020px) {
            .menu-toggle {
                display:inline-flex;
                align-items:center;
                justify-content:center;
            }
            .nav-links {
                position:absolute;
                left:12px;
                right:12px;
                top:calc(100% + 8px);
                flex-direction:column;
                align-items:stretch;
                gap:.15rem;
                padding:.6rem;
                background:rgba(255,255,255,.96);
                border:1px solid rgba(255,255,255,.9);
                border-radius:20px;
                box-shadow:0 18px 40px rgba(0,0,0,.14);
                opacity:0;
                visibility:hidden;
                transform:translateY(-8px);
                transition:.2s;
            }
            .nav-links.open {
                opacity:1;
                visibility:visible;
                transform:none;
            }
            .nav-btn {
                padding:.75rem 1rem;
                border-radius:14px;
            }
            .nav-sep {
                display:none;
            }
            .nav-btn.logout {
                margin-top:.3rem;
                justify-content:center;
            }
        }
        @media (max-width: 420px) {
            .brand-tag { display:none; }
            .brand-name { font-size:1.2rem; }
        }

        .page-container {
            position:relative;
            z-index:1;
        }
        .page-heading-bar {
            display:inline-flex;
            align-items:center;
            gap:.55rem;
            margin-bottom:1.1rem;
            padding:.45rem 1.15rem;
            border-radius:999px;
            background:rgba(255,255,255,.78);
            -webkit-backdrop-filter:blur(10px);
            backdrop-filter:blur(10px);
            border:1px solid rgba(255,255,255,.88);
            box-shadow:0 6px 18px rgba(74,59,47,.08);
        }
        .page-heading-bar h1 {
            margin:0;
            font-size:1.45rem;
            font-weight:700;
            color:var(--plum);
        }

        .btn-rose { background:linear-gradient(180deg,#d46f83,var(--rose-dark)); color:#fff; border:0; font-weight:700; box-shadow:0 4px 12px rgba(201,102,122,.3); }
        .btn-rose:hover { color:#fff; filter:brightness(1.05); }
        .btn-outline-rose { border:1px solid var(--rose); color:var(--rose-dark); background:#fff; }
        .btn-outline-rose:hover { background:var(--rose); color:#fff; }
        .card {
            border:1px solid rgba(255,255,255,.84);
            border-radius:16px;
            background:rgba(255,255,255,.92);
            -webkit-backdrop-filter:blur(10px);
            backdrop-filter:blur(10px);
            box-shadow:0 8px 24px rgba(74,59,47,.1);
        }
        .price { color:var(--rose-dark); font-weight:700; }
        .meta { color:var(--muted); font-size:.9rem; }
        .form-control:focus,.form-select:focus { border-color:var(--rose); box-shadow:0 0 0 .2rem rgba(201,102,122,.2); }
        .form-check-input:checked { background-color:var(--rose); border-color:var(--rose); }
        .btn-saf { background: linear-gradient(135deg, #D36B7A 0%, #c25a69 100%); color: #fff; border: 0; border-radius: 9px; padding: 8px 18px; font-weight: 600; box-shadow: 0 4px 15px rgba(211,107,122,.3); transition: all .3s; }
        .btn-saf:hover { color: #fff; transform: translateY(-2px); }
        .btn-outline-saf { border: 1px solid #D36B7A; color: #D36B7A; border-radius: 9px; background: #fff; }
        .btn-outline-saf:hover { background: #D36B7A; color: #fff; }
        .card-saf {
            background: rgba(255,255,255,.94);
            -webkit-backdrop-filter:blur(10px);
            backdrop-filter:blur(10px);
            border: 1px solid rgba(255,255,255,.86);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(211,107,122,.14);
        }
    </style>
    @stack('head')
</head>
<body>
<div id="leaves" aria-hidden="true"></div>

<header class="topbar">
    <div class="inner">
        <a href="{{ url('/catalog') }}" class="brand" aria-label="Saflorist - beranda katalog">
            <span class="brand-logo">
                <img src="{{ asset('images/logo-saflorist-lama.png') }}" alt="Saflorist">
            </span>
            <span class="brand-text">
                <span class="brand-name">Saflorist</span>
                <span class="brand-tag">Premium Flowers</span>
            </span>
        </a>

        <button type="button" class="menu-toggle" id="menuToggle" aria-label="Buka menu" aria-expanded="false" aria-controls="navLinks">
            <i class="bi bi-list"></i>
        </button>

        <nav class="nav-links" id="navLinks">
            <a href="{{ url('/paket') }}" class="nav-btn {{ request()->is('paket*') ? 'active' : '' }}">
                <i class="bi bi-box2-heart"></i>Paket
            </a>
            <a href="{{ url('/catalog') }}" class="nav-btn {{ request()->is('catalog*') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>Katalog
            </a>
            <a href="{{ route('custom.create') }}" class="nav-btn {{ request()->routeIs('custom.*') || request()->is('custom*') ? 'active' : '' }}">
                <i class="bi bi-brush"></i>Buat Custom
            </a>
            @auth
                <a href="{{ url('/orders') }}" class="nav-btn {{ request()->is('orders*') || request()->routeIs('history.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>Riwayat Pesanan
                </a>
                <a href="{{ url('/profile') }}" class="nav-btn {{ request()->is('profile*') || request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person"></i>Profil
                </a>
            @endauth

            @auth
                <span class="nav-sep" aria-hidden="true"></span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="nav-btn logout">
                        <i class="bi bi-box-arrow-right"></i>Keluar
                    </button>
                </form>
            @else
                <span class="nav-sep" aria-hidden="true"></span>
                <a href="{{ route('login') }}" class="nav-btn logout">
                    <i class="bi bi-box-arrow-in-right"></i>Masuk
                </a>
                <a href="{{ route('register') }}" class="nav-btn active">
                    <i class="bi bi-person-plus"></i>Daftar
                </a>
            @endauth
        </nav>
    </div>
</header>

<main class="container page-container pb-4">
    @hasSection('heading')
        <div class="page-heading-bar">
            <h1>@yield('heading')</h1>
        </div>
    @endif

    @yield('content')
</main>

<script>
    // Membuat daun jatuh hijau dengan ukuran, kecepatan, dan posisi acak
    (function () {
        var box = document.getElementById('leaves');
        if (box) {
            var total = window.innerWidth < 600 ? 14 : 28;
            for (var i = 0; i < total; i++) {
                var leaf = document.createElement('div');
                var size = 14 + Math.random() * 22;
                var fall = 9 + Math.random() * 10;
                var sway = 3 + Math.random() * 3;
                leaf.className = 'leaf';
                leaf.style.left = (Math.random() * 100) + '%';
                leaf.style.width = size + 'px';
                leaf.style.height = size + 'px';
                leaf.style.animationDuration = fall + 's, ' + sway + 's';
                leaf.style.animationDelay = (-Math.random() * fall) + 's, ' + (-Math.random() * sway) + 's';
                leaf.style.filter = 'hue-rotate(' + (Math.random() * 40 - 20) + 'deg) brightness(' + (0.85 + Math.random() * 0.4) + ')';
                box.appendChild(leaf);
            }
        }

        // Menu mobile: buka/tutup, tutup saat klik di luar atau tekan Esc
        var btn = document.getElementById('menuToggle');
        var menu = document.getElementById('navLinks');
        if (!btn || !menu) return;
        function setOpen(open) {
            menu.classList.toggle('open', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            var icon = btn.querySelector('i');
            if (icon) icon.className = open ? 'bi bi-x-lg' : 'bi bi-list';
        }
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            setOpen(!menu.classList.contains('open'));
        });
        document.addEventListener('click', function (e) {
            if (!menu.contains(e.target)) setOpen(false);
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setOpen(false);
        });
    })();
</script>

{{-- tombol WhatsApp admin --}}
@include('partials.wa-float')

@stack('scripts')

<link rel="stylesheet" href="{{ asset('css/flower-curtain.css') }}">
<script src="{{ asset('js/flower-curtain.js') }}"></script>
</body>
</html>