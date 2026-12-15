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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* Palet Toko Bunga: Burgundy #3E0E14, Dusty Rose #8E2A3B, Baby Pink #EBBDB7, Olive #5B6B30, Ivory #F5E2A9.
           Ubah warna di sini saja. */
        :root {
            --sf-bg: #fdf1f1; --sf-cream: #fdf1f1;
            --sf-pink: #b24a5c; --sf-pink-dark: #8e2a3b;
            --sf-pink-soft: #fbe4e3; --sf-pink-mid: #ebbdb7;
            --sf-green: #5b6b30; --sf-green-soft: #e9eed2;
            --sf-gold: #f5e2a9; --sf-gold-soft: #fcf3d4; --sf-gold-dark: #7a5f1c;
            --sf-sage: #8d9b5c; --sf-sage-dark: #5b6b30;
            --sf-text: #5a3a3d; --sf-muted: #8c7173; --sf-border: #f3d3d2;
            --sf-heading: #6b1d2b;
            --sf-font-heading: 'Playfair Display', serif;
            --sf-font-body: 'Lato', sans-serif;
            --bs-primary-rgb: 178,74,92; --bs-success-rgb: 91,107,48;
            --bs-danger-rgb: 142,42,59; --bs-warning-rgb: 245,226,169;
        }

        /* latar: blush lembut seperti halaman login */
        body {
            color: var(--sf-text); font-family: var(--sf-font-body); position: relative;
            background:
                radial-gradient(circle at 50% 38%, rgba(255,255,255,.95) 0, transparent 46%),
                radial-gradient(circle at 12% 12%, rgba(247,198,205,.75) 0, transparent 38%),
                radial-gradient(circle at 92% 88%, rgba(245,200,200,.75) 0, transparent 40%),
                radial-gradient(circle at 90% 10%, rgba(245,226,169,.45) 0, transparent 30%),
                linear-gradient(160deg, #fff5f5 0%, #fdeaea 55%, #fbe0e1 100%);
            background-attachment: fixed;
        }
        h1, h2, h3, h4, h5 { font-family: var(--sf-font-heading); font-weight: 700; color: var(--sf-heading); }
        a { color: var(--sf-pink-dark); }
        a:hover { color: var(--sf-pink); }

        /* dekorasi bunga: kelopak di pojok + kelopak jatuh pelan */
        .sf-deco { position: fixed; inset: 0; pointer-events: none; z-index: 0; overflow: hidden; }
        .sf-deco .c { position: absolute; width: 340px; height: 340px; background-repeat: no-repeat; background-size: contain;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 340 340'%3E%3Cdefs%3E%3ClinearGradient id='a' x1='0' y1='0' x2='0' y2='1'%3E%3Cstop offset='0' stop-color='%23f7c6cd' stop-opacity='.9'/%3E%3Cstop offset='1' stop-color='%23d9788a' stop-opacity='.6'/%3E%3C/linearGradient%3E%3C/defs%3E%3Cg%3E%3Cellipse cx='0' cy='120' rx='16' ry='120' transform='rotate(-84)' fill='%235b6b30' opacity='.22'/%3E%3Cellipse cx='0' cy='120' rx='16' ry='120' transform='rotate(-4)' fill='%235b6b30' opacity='.18'/%3E%3Cg fill='url(%23a)'%3E%3Cellipse cx='0' cy='150' rx='30' ry='150' transform='rotate(-72)' opacity='.45'/%3E%3Cellipse cx='0' cy='150' rx='30' ry='150' transform='rotate(-52)' opacity='.6'/%3E%3Cellipse cx='0' cy='150' rx='30' ry='150' transform='rotate(-32)' opacity='.75'/%3E%3Cellipse cx='0' cy='150' rx='30' ry='150' transform='rotate(-12)' opacity='.55'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"); }
        .sf-deco .tl { top: 0; left: 0; }
        .sf-deco .tr { top: 0; right: 0; transform: scaleX(-1); }
        .sf-deco .bl { bottom: 0; left: 0; transform: scaleY(-1); }
        .sf-deco .br { bottom: 0; right: 0; transform: scale(-1,-1); }
        .sf-fp { position: absolute; top: -30px; left: var(--x); width: var(--s); height: var(--s);
                 background: linear-gradient(135deg, #f7c6cd, #e08a9a); border-radius: 100% 0 100% 0; opacity: .55;
                 animation: sfFall var(--d) linear infinite; animation-delay: var(--l); }
        @keyframes sfFall {
            0%   { transform: translate(0,-30px) rotate(0deg); }
            50%  { transform: translate(40px,55vh) rotate(180deg); }
            100% { transform: translate(-20px,110vh) rotate(360deg); }
        }
        @media (prefers-reduced-motion: reduce) { .sf-fp { animation: none; display: none; } }

        /* kerangka: sidebar + konten */
        .sf-shell { display: flex; min-height: 100vh; position: relative; z-index: 1; }
        .sf-main { flex: 1; min-width: 0; }
        .sf-content { padding: 6px clamp(16px, 3vw, 40px) 40px; }

        /* menu kiri: putih susu transparan, teks burgundy */
        .sf-side { flex: 0 0 260px; width: 260px; color: var(--sf-text); padding: 26px 18px;
                   background: rgba(255,255,255,.72); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
                   border-right: 1px solid #f3d3d2; box-shadow: 8px 0 30px rgba(178,74,92,.08);
                   position: sticky; top: 0; height: 100vh; display: flex; flex-direction: column; overflow-y: auto; }
        .sf-brand { font-family: var(--sf-font-heading); font-size: 1.5rem; font-weight: 700; letter-spacing: .08em; margin-bottom: 28px; color: var(--sf-heading); }
        .sf-brand::before { content: "\273F "; color: var(--sf-pink); }
        .sf-brand small { display: block; font-family: var(--sf-font-body); font-size: .7rem; letter-spacing: .2em; text-transform: uppercase; color: var(--sf-green); font-weight: 700; }
        .sf-label { font-size: .7rem; letter-spacing: .15em; text-transform: uppercase; color: var(--sf-green); margin: 0 0 10px 12px; font-weight: 700; }
        .sf-nav a { display: flex; align-items: center; gap: 12px; color: #6b3a41; text-decoration: none; padding: 11px 16px;
                    border-radius: 999px; margin-bottom: 8px; font-weight: 700; font-size: .92rem; transition: .2s; }
        .sf-nav a i { color: var(--sf-green); }
        .sf-nav a:hover { background: #fde8e8; color: var(--sf-pink-dark); }
        .sf-nav a.active { background: linear-gradient(135deg, #d9788a 0%, #b24a5c 100%); color: #fff; box-shadow: 0 8px 18px rgba(178,74,92,.32); }
        .sf-nav a.active i { color: #fff; }
        .sf-user { border-top: 1px dashed #ebbdb7; padding-top: 16px; }
        .sf-avatar { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, #f7c6cd, #ebbdb7); color: var(--sf-pink-dark); display: grid; place-items: center; font-weight: 700; }
        .sf-logout { background: var(--sf-green-soft); color: var(--sf-green); border: 0; border-radius: 999px; }
        .sf-logout:hover { background: #dbe4b8; color: #46541f; }
        .sf-top { display: none; align-items: center; gap: 10px; padding: 12px 16px; background: #fff; border-bottom: 1px solid var(--sf-border); }
        .sf-backdrop { display: none; }
        @media (max-width: 991.98px) {
            .sf-side { position: fixed; left: 0; top: 0; z-index: 1040; transform: translateX(-100%); transition: transform .25s; background: rgba(255,255,255,.96); }
            .sf-side.open { transform: none; }
            .sf-side.open + .sf-backdrop { display: block; position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 1030; }
            .sf-top { display: flex; }
            /* bar atas tetap menempel di layar saat halaman di-scroll */
            .sf-top { position: sticky; top: 0; z-index: 1020; box-shadow: 0 4px 14px rgba(178, 74, 92, .12); }
        }

        /* layar lebar: menu kiri bisa dibuka-tutup */
        @media (min-width: 992px) {
            .sf-side { transition: margin-left .25s ease; }
            .sf-shell.collapsed .sf-side { margin-left: -260px; }
            .sf-top { display: flex; background: transparent; border-bottom: 0; padding: 8px clamp(16px, 3vw, 40px) 0; }
            .sf-top-brand { display: none; }
            .sf-top .btn { padding: 2px 8px; line-height: 1; }
            .sf-top .bi-list { font-size: 1.5rem !important; }
        }

        /* kartu: putih susu, bulat, tepi baby pink */
        .card { border: 2px solid rgba(255,255,255,.9); border-radius: 28px; background: rgba(255,255,255,.9);
                box-shadow: 0 12px 32px rgba(178,74,92,.13); overflow: hidden; }
        .card-header { background: linear-gradient(90deg, #fde4e4 0%, #fff4f4 55%, #fcf3d4 100%); color: var(--sf-heading);
                       border-bottom: 1px solid #f3d3d2; font-weight: 700; padding: 16px 22px; }
        .table > :not(caption) > * > * { border-color: var(--sf-border); }
        .table-light { --bs-table-bg: var(--sf-pink-soft); --bs-table-color: var(--sf-text); }
        .table-hover > tbody > tr:hover > * { --bs-table-hover-bg: #fff1f1; }
        .form-control, .form-select { border-radius: 14px; border-color: #f0d3d3; }
        .form-control:focus, .form-select:focus { border-color: var(--sf-pink-mid); box-shadow: 0 0 0 .22rem rgba(178,74,92,.15); }
        .form-label { font-size: .85rem; font-weight: 700; }
        .badge { border-radius: 999px; font-weight: 700; padding: .45em .8em; }
        .alert { border-radius: 18px; border: 0; }

        /* tombol: pill bulat */
        .btn { border-radius: 999px; font-weight: 700; letter-spacing: .3px; white-space: nowrap; transition: all .25s; padding-left: 1.1rem; padding-right: 1.1rem; }
        .btn-sm { padding-left: .9rem; padding-right: .9rem; }
        .btn-primary { color: #fff; border: 0; background: linear-gradient(135deg, #de8294 0%, #b24a5c 100%); box-shadow: 0 6px 16px rgba(178,74,92,.32); }
        .btn-primary:hover, .btn-primary:focus-visible, .btn-primary:active { color: #fff !important; border: 0; background: linear-gradient(135deg, #d2697d 0%, #8e2a3b 100%) !important; transform: translateY(-2px); }
        .btn-outline-primary { --bs-btn-color: var(--sf-pink); --bs-btn-border-color: var(--sf-pink-mid); --bs-btn-bg: #fff;
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--sf-pink); --bs-btn-hover-border-color: var(--sf-pink);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: var(--sf-pink-dark); --bs-btn-active-border-color: var(--sf-pink-dark); }
        .btn-outline-success { --bs-btn-color: var(--sf-green); --bs-btn-border-color: #c9d49a; --bs-btn-bg: #fff;
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--sf-green); --bs-btn-hover-border-color: var(--sf-green);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: var(--sf-green); --bs-btn-active-border-color: var(--sf-green); }
        .btn-secondary { --bs-btn-color: var(--sf-pink-dark); --bs-btn-bg: var(--sf-pink-soft); --bs-btn-border-color: var(--sf-pink-mid);
            --bs-btn-hover-color: var(--sf-pink-dark); --bs-btn-hover-bg: var(--sf-pink-mid); --bs-btn-hover-border-color: var(--sf-pink-mid);
            --bs-btn-active-color: var(--sf-pink-dark); --bs-btn-active-bg: var(--sf-pink-mid); --bs-btn-active-border-color: var(--sf-pink-mid); }
        .btn-warning { --bs-btn-bg: #f5e2a9; --bs-btn-border-color: #f5e2a9; --bs-btn-color: #6b5316;
            --bs-btn-hover-bg: #ecd48c; --bs-btn-hover-border-color: #ecd48c; --bs-btn-hover-color: #4f3c0e; }
        .btn-link { color: var(--sf-pink-dark); text-decoration: none; }

        /* TOMBOL ADMIN: SERAGAM SEPERTI CATAT MUTASI */
        .sf-content .btn:not(.btn-link) {
            color: #fff !important;
            background: linear-gradient(135deg, #de8294 0%, #b24a5c 100%) !important;
            border: 0 !important;
            border-radius: 999px !important;
            box-shadow: 0 6px 16px rgba(178, 74, 92, .32) !important;
            font-weight: 700;
            letter-spacing: .3px;
            transition: all .25s ease;
        }

        .sf-content .btn:not(.btn-link):hover,
        .sf-content .btn:not(.btn-link):focus-visible {
            color: #fff !important;
            background: linear-gradient(135deg, #d2697d 0%, #8e2a3b 100%) !important;
            border: 0 !important;
            box-shadow: 0 8px 20px rgba(142, 42, 59, .35) !important;
            transform: translateY(-2px);
        }

        .sf-content .btn:not(.btn-link):active {
            color: #fff !important;
            background: linear-gradient(135deg, #d2697d 0%, #8e2a3b 100%) !important;
            border: 0 !important;
            transform: scale(.96);
            animation: sfButtonGoyang .3s ease;
        }

        @keyframes sfButtonGoyang {
            0%, 100% { transform: rotate(0deg) scale(.96); }
            25%      { transform: rotate(-2deg) scale(.96); }
            75%      { transform: rotate(2deg) scale(.96); }
        }

        .sf-content .table thead th {
            text-align: center !important;
            vertical-align: middle !important;
        }

        @media (prefers-reduced-motion: reduce) {
            .sf-content .btn:not(.btn-link) {
                transition: none;
                animation: none !important;
            }
        }

        .bd-card { background: linear-gradient(135deg, #fff 0%, #fde8e8 100%); border: 2px solid #fff; box-shadow: 0 12px 32px rgba(178,74,92,.13); }
        .row > div:nth-child(1) > .bd-card { background: linear-gradient(135deg, #fff 0%, #eef1d9 100%); box-shadow: 0 12px 32px rgba(91,107,48,.14); }
        .row > div:nth-child(2) > .bd-card { background: linear-gradient(135deg, #fff 0%, #fdf1cc 100%); box-shadow: 0 12px 32px rgba(190,150,50,.14); }
        .bd-banner { background: linear-gradient(120deg, #fde4e4 0%, #fff6f6 50%, #fcf3d4 100%); border: 2px solid #fff; }
        .bd-track { background: #fff; }
        .bd-track span { background: linear-gradient(90deg, #8d9b5c, #c3cf8f); }
        .bd-dot.on { background: var(--sf-pink); border-color: var(--sf-pink); }
        .bd-tile { background: #fff; border-color: var(--sf-border); }
        .bd-tile:hover { background: var(--sf-pink-soft); }

        .s-green { background: linear-gradient(135deg, #e3e9c4 0%, #f3f6e3 100%); color: #4a5a25; }
        .s-gold  { background: linear-gradient(135deg, #f9e9b4 0%, #fdf6dc 100%); color: #7a5f1c; }
        .s-pink  { background: linear-gradient(135deg, #f3c4c2 0%, #fbe6e4 100%); color: #8e2a3b; }
        .s-dark  { background: linear-gradient(135deg, #cf6577 0%, #a03a4d 100%); color: #fff; }

        .sf-content .fl-page {
            background: transparent;
            min-height: 0;
            overflow: visible;
        }
        .sf-content .fl-page::before,
        .sf-content .fl-page::after {
            content: none;
            display: none;
        }
    
    /* ===== PAGINATION KAPSUL (tanpa tulisan "Showing"; nomor tampil di HP juga) ===== */
    nav.justify-items-center { width: 100%; justify-content: center !important; margin-top: 1.4rem; }
    nav.justify-items-center > .d-sm-none { display: none !important; }
    nav.justify-items-center > .flex-sm-fill { display: flex !important; justify-content: center !important; flex: 0 1 auto !important; }
    nav.justify-items-center .flex-sm-fill > div.small { display: none !important; }
    nav.justify-items-center .flex-sm-fill > div:last-child {
        background: rgba(255,255,255,.6); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,.85); border-radius: 999px; padding: .4rem .55rem;
        box-shadow: 0 8px 22px rgba(0,0,0,.10); max-width: 100%;
    }
    .pagination { gap: .35rem; flex-wrap: wrap; justify-content: center; margin: 0; }
    .pagination .page-link {
        min-width: 38px; height: 38px; padding: 0 .85rem; display: inline-flex; align-items: center; justify-content: center;
        border: 0; border-radius: 999px !important; margin: 0 !important; background: rgba(255,255,255,.9);
        color: #8e2a3b; font-weight: 700; font-size: .88rem; box-shadow: 0 2px 8px rgba(178,74,92,.14);
        transition: background .2s, color .2s, transform .15s, box-shadow .2s;
    }
    .pagination .page-link:hover { background: #fff; color: #6b1d2b; transform: translateY(-2px); box-shadow: 0 6px 14px rgba(178,74,92,.22); }
    .pagination .page-link:focus { box-shadow: 0 0 0 .2rem rgba(178,74,92,.25); }
    .pagination .page-item.active .page-link { background: linear-gradient(135deg, #de8294, #b24a5c); color: #fff; box-shadow: 0 6px 14px rgba(178,74,92,.38); }
    .pagination .page-item.disabled .page-link { opacity: .45; background: rgba(255,255,255,.6); box-shadow: none; transform: none; }

    /* Jaring pengaman: kalau halaman masih memakai pagination bawaan Laravel (markup Tailwind),
       panah SVG tidak lagi raksasa dan tampil sebagai kapsul pink yang sama */
    nav[role="navigation"]:not(.justify-items-center) svg { width: 1rem !important; height: 1rem !important; }
    nav[role="navigation"]:not(.justify-items-center) > div:first-child { display: none !important; }
    nav[role="navigation"]:not(.justify-items-center) > div:last-child {
        display: flex !important; flex-direction: column; align-items: center; gap: .6rem; width: 100%;
    }
    nav[role="navigation"]:not(.justify-items-center) p { margin: 0; font-size: .82rem; color: var(--sf-muted); }
    nav[role="navigation"]:not(.justify-items-center) > div:last-child > div:last-child > span {
        display: inline-flex; flex-wrap: wrap; justify-content: center; gap: .35rem;
        background: rgba(255,255,255,.6); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,.85); border-radius: 999px; padding: .4rem .55rem;
        box-shadow: 0 8px 22px rgba(0,0,0,.10); max-width: 100%;
    }
    nav[role="navigation"]:not(.justify-items-center) a,
    nav[role="navigation"]:not(.justify-items-center) span[aria-disabled="true"] > span,
    nav[role="navigation"]:not(.justify-items-center) span[aria-current="page"] > span {
        min-width: 38px; height: 38px; padding: 0 .85rem; display: inline-flex; align-items: center; justify-content: center;
        border: 0; border-radius: 999px; background: rgba(255,255,255,.9); color: #8e2a3b; font-weight: 700; font-size: .88rem;
        text-decoration: none; box-shadow: 0 2px 8px rgba(178,74,92,.14); transition: transform .15s, box-shadow .2s;
    }
    nav[role="navigation"]:not(.justify-items-center) a:hover { transform: translateY(-2px); color: #6b1d2b; box-shadow: 0 6px 14px rgba(178,74,92,.22); }
    nav[role="navigation"]:not(.justify-items-center) span[aria-current="page"] > span { background: linear-gradient(135deg, #de8294, #b24a5c); color: #fff; box-shadow: 0 6px 14px rgba(178,74,92,.38); }
    nav[role="navigation"]:not(.justify-items-center) span[aria-disabled="true"] > span { opacity: .45; background: rgba(255,255,255,.6); box-shadow: none; }
    nav[role="navigation"]:not(.justify-items-center) span.relative { display: inline-flex; gap: .35rem; flex-wrap: wrap; }
</style>
    @stack('styles')
</head>
<body>
<div class="sf-deco" aria-hidden="true">
    <span class="c tl"></span><span class="c tr"></span><span class="c bl"></span><span class="c br"></span>
    <span class="sf-fp" style="--x:8%;  --s:16px; --d:26s; --l:-4s"></span>
    <span class="sf-fp" style="--x:22%; --s:12px; --d:32s; --l:-14s"></span>
    <span class="sf-fp" style="--x:38%; --s:18px; --d:28s; --l:-9s"></span>
    <span class="sf-fp" style="--x:55%; --s:13px; --d:35s; --l:-20s"></span>
    <span class="sf-fp" style="--x:70%; --s:17px; --d:30s; --l:-2s"></span>
    <span class="sf-fp" style="--x:84%; --s:12px; --d:27s; --l:-17s"></span>
    <span class="sf-fp" style="--x:93%; --s:15px; --d:33s; --l:-11s"></span>
</div>

<div class="sf-shell">
    <script>try{if(localStorage.getItem('sfCollapsed')==='1'&&innerWidth>=992)document.querySelector('.sf-shell').classList.add('collapsed')}catch(e){}</script>

    <aside class="sf-side" id="sfSide">
        <div class="sf-brand">SAFLORIST<small>Admin Panel</small></div>

        <div class="sf-label">Menu</div>
        <nav class="sf-nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2-fill"></i> Beranda</a>
            @if (Route::has('admin.orders.index'))
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><i class="bi bi-bag-heart"></i> Pesanan</a>
            @endif
            @if (Route::has('admin.categories.index'))
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="bi bi-tags"></i> Kategori</a>
            @endif
            @if (Route::has('admin.products.index'))
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><i class="bi bi-shop"></i> Produk</a>
            @endif
            @if (Route::has('admin.custom-options.index'))
                <a href="{{ route('admin.custom-options.index') }}" class="{{ request()->routeIs('admin.custom-options.*') ? 'active' : '' }}"><i class="bi bi-sliders"></i> Opsi Custom</a>
            @endif
            <a href="{{ route('admin.materials.index') }}" class="{{ request()->routeIs('admin.materials.*') ? 'active' : '' }}"><i class="bi bi-flower1"></i> Bahan</a>
            <a href="{{ route('admin.stock.index') }}" class="{{ request()->routeIs('admin.stock.*') ? 'active' : '' }}"><i class="bi bi-arrow-left-right"></i> Mutasi Stok</a>
            @if (Route::has('admin.customers.index'))
                <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}"><i class="bi bi-people"></i> Pelanggan</a>
            @endif
            @if (Route::has('admin.reports.index'))
                <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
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
            <button class="btn btn-sm" type="button" onclick="sfToggle()" aria-label="Buka atau tutup menu"><i class="bi bi-list fs-4"></i></button>
            <span class="fw-bold sf-top-brand" style="font-family: var(--sf-font-heading); letter-spacing: .08em">SAFLORIST</span>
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
<script>
function sfToggle() {
    if (window.matchMedia('(min-width: 992px)').matches) {
        var shell = document.querySelector('.sf-shell');
        shell.classList.toggle('collapsed');
        try { localStorage.setItem('sfCollapsed', shell.classList.contains('collapsed') ? '1' : '0'); } catch (e) {}
    } else {
        document.getElementById('sfSide').classList.toggle('open');
    }
}
</script>
@stack('scripts')
</body>
</html>