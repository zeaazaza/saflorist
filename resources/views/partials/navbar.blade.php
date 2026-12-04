{{-- Navbar pelanggan Saflorist. Pasang di layout dengan: @include('layouts.partials.navbar') --}}
@php
    $links = [
        ['Paket',           route('packages.index'),  request()->routeIs('packages.*')],
        ['Katalog',         route('shop.catalog'),    request()->routeIs('shop.*')],
        ['Buat Custom',     route('custom.create'),   request()->routeIs('custom.*')],
        ['Riwayat Pesanan', route('history.index'),   request()->routeIs('history.*', 'orders.*', 'checkout.*', 'payment.*')],
        ['Profil',          route('profile.show'),    request()->routeIs('profile.*')],
    ];
@endphp

@once
<style>
    .sfn {
        --sfn-green: #3f5f4c;          /* teks hijau lembut */
        --sfn-green-deep: #2f4a3a;
        --sfn-sage: #dfeadf;           /* latar hijau sage lembut */
        --sfn-sage-line: rgba(143, 174, 147, .38);
        --sfn-rose: #d36b7a;
        --sfn-rose-dark: #c25a69;
        position: sticky; top: 0; z-index: 1030;
        background: linear-gradient(135deg, rgba(228, 238, 229, .94) 0%, rgba(214, 229, 217, .94) 100%);
        -webkit-backdrop-filter: blur(12px); backdrop-filter: blur(12px);
        border-bottom: 1px solid var(--sfn-sage-line);
        box-shadow: 0 6px 22px rgba(63, 95, 76, .10);
        font-family: 'Lato', sans-serif;
    }
    .sfn-in {
        max-width: 1180px; margin: 0 auto; padding: .6rem 1.25rem;
        display: flex; align-items: center; justify-content: space-between; gap: 1rem;
    }

    /* merek: logo arch + nama */
    .sfn-brand { display: flex; align-items: center; gap: .75rem; text-decoration: none; min-width: 0; }
    .sfn-logo {
        width: 44px; height: 50px; flex: none; object-fit: cover; background: #fff; display: block;
        border-radius: 999px 999px 12px 12px;
        border: 2px solid rgba(255, 255, 255, .95);
        box-shadow: 0 6px 14px rgba(211, 107, 122, .22);
        outline: 1px solid rgba(211, 107, 122, .4); outline-offset: 3px;
        font-size: 0; /* sembunyikan teks alt bila gambar gagal dimuat */
    }
    .sfn-name { display: flex; flex-direction: column; line-height: 1.1; min-width: 0; }
    .sfn-name b {
        font-family: 'Playfair Display', serif; font-size: 1.25rem; font-weight: 700;
        letter-spacing: .06em; color: var(--sfn-green-deep); text-transform: uppercase;
    }
    .sfn-name small {
        font-size: .68rem; letter-spacing: .16em; text-transform: uppercase; font-weight: 700;
        color: var(--sfn-rose-dark); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }

    /* menu */
    .sfn-menu { display: flex; align-items: center; gap: .25rem; margin: 0; padding: 0; list-style: none; }
    .sfn-menu a, .sfn-menu button {
        display: inline-flex; align-items: center; padding: .5rem 1rem; border-radius: 999px;
        font-size: .86rem; font-weight: 700; letter-spacing: .02em; text-decoration: none;
        color: var(--sfn-green); background: transparent; border: 0; cursor: pointer;
        transition: background .22s, color .22s, transform .22s, box-shadow .22s;
        font-family: inherit; white-space: nowrap;
    }
    .sfn-menu a:hover { background: rgba(255, 255, 255, .75); color: var(--sfn-green-deep); transform: translateY(-1px); }
    .sfn-menu a.on {
        color: #fff; background: linear-gradient(135deg, var(--sfn-rose), var(--sfn-rose-dark));
        box-shadow: 0 6px 14px rgba(211, 107, 122, .35);
    }
    .sfn-sep { width: 1px; height: 22px; background: var(--sfn-sage-line); margin: 0 .5rem; }
    .sfn-menu .sfn-out { background: rgba(255, 255, 255, .8); color: var(--sfn-rose-dark); border: 1px solid rgba(211, 107, 122, .28); }
    .sfn-menu .sfn-out:hover { background: var(--sfn-rose); color: #fff; border-color: transparent; transform: translateY(-1px); }
    .sfn a:focus-visible, .sfn button:focus-visible { outline: 3px solid rgba(211, 107, 122, .45); outline-offset: 2px; }

    /* tombol hamburger (HP/tablet) */
    .sfn-burger {
        display: none; width: 44px; height: 44px; border-radius: 14px; border: 1px solid var(--sfn-sage-line);
        background: rgba(255, 255, 255, .8); cursor: pointer; padding: 0; position: relative;
    }
    .sfn-burger span, .sfn-burger span::before, .sfn-burger span::after {
        content: ""; position: absolute; left: 12px; right: 12px; height: 2px; border-radius: 2px;
        background: var(--sfn-green-deep); transition: transform .25s, opacity .25s, top .25s;
    }
    .sfn-burger span { top: 21px; }
    .sfn-burger span::before { left: 0; right: 0; top: -7px; }
    .sfn-burger span::after  { left: 0; right: 0; top: 7px; }
    .sfn.open .sfn-burger span { background: transparent; }
    .sfn.open .sfn-burger span::before { top: 0; transform: rotate(45deg); }
    .sfn.open .sfn-burger span::after  { top: 0; transform: rotate(-45deg); }

    @media (max-width: 900px) {
        .sfn-burger { display: block; }
        .sfn-menu {
            position: absolute; left: 0; right: 0; top: 100%; flex-direction: column; align-items: stretch;
            gap: .35rem; padding: .85rem 1.25rem 1.1rem;
            background: linear-gradient(180deg, rgba(228, 238, 229, .98), rgba(238, 244, 238, .98));
            border-bottom: 1px solid var(--sfn-sage-line); box-shadow: 0 16px 28px rgba(63, 95, 76, .14);
            opacity: 0; visibility: hidden; transform: translateY(-8px); transition: opacity .22s, transform .22s, visibility .22s;
        }
        .sfn.open .sfn-menu { opacity: 1; visibility: visible; transform: none; }
        .sfn-menu a, .sfn-menu button { width: 100%; justify-content: center; padding: .7rem 1rem; }
        .sfn-sep { display: none; }
    }
    @media (max-width: 420px) { .sfn-name small { display: none; } }
    @media (prefers-reduced-motion: reduce) { .sfn *, .sfn *::before, .sfn *::after { transition: none !important; } }
</style>
@endonce;

@include('partials.navbar')

<header class="sfn" id="sfn">
    <div class="sfn-in">
        <a href="{{ route('shop.catalog') }}" class="sfn-brand" aria-label="Saflorist - beranda">
            <img src="{{ asset('images/logo-saflorist.png') }}" alt="" class="sfn-logo">
            <span class="sfn-name">
                <b>Saflorist</b>
                <small>@yield('heading', 'Premium Flowers')</small>
            </span>
        </a>

        <button class="sfn-burger" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="sfn-menu"
                onclick="var h=document.getElementById('sfn');var o=h.classList.toggle('open');this.setAttribute('aria-expanded',o);">
            <span></span>
        </button>

        <ul class="sfn-menu" id="sfn-menu">
            @auth
                @foreach ($links as [$label, $url, $active])
                    <li><a href="{{ $url }}" class="{{ $active ? 'on' : '' }}" @if ($active) aria-current="page" @endif>{{ $label }}</a></li>
                @endforeach
                <li class="sfn-sep" aria-hidden="true"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="sfn-out">Keluar</button>
                    </form>
                </li>
            @else
                <li><a href="{{ route('packages.index') }}" class="{{ request()->routeIs('packages.*') ? 'on' : '' }}">Paket</a></li>
                <li><a href="{{ route('shop.catalog') }}" class="{{ request()->routeIs('shop.*') ? 'on' : '' }}">Katalog</a></li>
                <li class="sfn-sep" aria-hidden="true"></li>
                <li><a href="{{ route('login') }}">Masuk</a></li>
                <li><a href="{{ route('register') }}" class="on">Daftar</a></li>
            @endauth
        </ul>
    </div>
</header>