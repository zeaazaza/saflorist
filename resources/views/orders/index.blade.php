<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Paket Contoh - Saflorist</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --green:#2f5240;
      --green-dark:#244132;
      --rose:#c2577a;
      --rose-dark:#a2405f;
      --plum:#4a3b2f;
      --muted:#6f665c;
      --sage:#cfe0d5;
      --sage-light:#e4efe8;
      --sage-ink:#3d5d4b;
    }
    *{box-sizing:border-box}
    body{
      margin:0; font-family:'Lato',sans-serif; color:#3b332b; min-height:100vh;
      background:
        linear-gradient(rgba(255,255,255,.22), rgba(255,255,255,.22)),
        url("{{ asset('images/bgPelanggan.jpg') }}") center/cover fixed no-repeat,
        #e9d9d9;
    }

    /* ===== DAUN JATUH ===== */
    #leaves{position:fixed; inset:0; overflow:hidden; pointer-events:none; z-index:0}
    .leaf{
      position:absolute; top:-60px; opacity:.0;
      background:linear-gradient(135deg,#5f9b6e,#2f6b47);
      border-radius:0 100% 0 100%;
      box-shadow:inset -2px -2px 4px rgba(0,0,0,.12);
      animation-name:fall, sway;
      animation-timing-function:linear, ease-in-out;
      animation-iteration-count:infinite, infinite;
    }
    .leaf::after{
      content:""; position:absolute; left:10%; top:48%; width:80%; height:1px;
      background:rgba(255,255,255,.35); transform:rotate(-45deg); transform-origin:left center;
    }
    @keyframes fall{
      0%{ transform:translateY(-10vh) rotate(0deg); opacity:0 }
      10%{ opacity:.85 }
      90%{ opacity:.85 }
      100%{ transform:translateY(112vh) rotate(540deg); opacity:0 }
    }
    @keyframes sway{
      0%,100%{ margin-left:-30px }
      50%{ margin-left:30px }
    }
    @media (prefers-reduced-motion: reduce){ #leaves{display:none} }

    /* ===== NAVBAR (sama persis dengan /catalog) ===== */
    .topbar{
      position:sticky; top:10px; z-index:20; margin-top:10px; padding:0 12px;
    }
    .topbar .inner{
      max-width:1300px; margin:0 auto; padding:.5rem .6rem .5rem .55rem;
      display:flex; align-items:center; justify-content:space-between; gap:1rem;
      background:linear-gradient(120deg, rgba(228,239,232,.94), rgba(207,224,213,.94));
      -webkit-backdrop-filter:blur(14px) saturate(150%); backdrop-filter:blur(14px) saturate(150%);
      border:1px solid rgba(255,255,255,.8); border-radius:22px;
      box-shadow:0 10px 28px rgba(61,93,75,.16), inset 0 1px 0 rgba(255,255,255,.75);
    }

    .brand{display:flex; align-items:center; gap:.75rem; text-decoration:none; min-width:0}
    .brand-logo{
      width:48px; height:48px; flex:none; border-radius:15px; overflow:hidden; background:#fff;
      box-shadow:0 0 0 2px rgba(255,255,255,.9), 0 4px 12px rgba(61,93,75,.18);
    }
    .brand-logo img{
      width:100%; height:100%; object-fit:contain; display:block; padding:2px;
    }
    .brand-text{display:flex; flex-direction:column; line-height:1}
    .brand-name{font-family:'Playfair Display',serif; font-weight:700; font-size:1.4rem; letter-spacing:.06em; color:#2f4a3b; text-transform:uppercase}
    .brand-tag{font-size:.58rem; letter-spacing:.34em; color:var(--rose); margin-top:5px; font-weight:700; text-transform:uppercase}

    .nav-links{display:flex; align-items:center; gap:.2rem}
    .nav-sep{width:1px; height:22px; background:rgba(61,93,75,.22); margin:0 .45rem}
    .nav-btn{
      display:inline-flex; align-items:center; gap:.45rem; border:0; background:transparent; color:var(--sage-ink);
      border-radius:999px; padding:.5rem .95rem; font-size:.86rem; font-weight:700; text-decoration:none; cursor:pointer;
      transition:background .2s, color .2s, transform .2s, box-shadow .2s; white-space:nowrap;
    }
    .nav-btn i{font-size:1rem; line-height:1}
    .nav-btn:hover{background:rgba(255,255,255,.75); color:var(--rose-dark); transform:translateY(-1px)}
    .nav-btn.active{
      background:linear-gradient(135deg,var(--rose),var(--rose-dark)); color:#fff;
      box-shadow:0 6px 14px rgba(162,64,95,.28);
    }
    .nav-btn.logout{background:rgba(255,255,255,.65); border:1px solid rgba(61,93,75,.2)}
    .nav-btn.logout:hover{background:#fff}

    .menu-toggle{
      display:none; width:44px; height:44px; border:0; border-radius:14px; cursor:pointer;
      background:rgba(255,255,255,.7); color:var(--sage-ink); font-size:1.5rem; line-height:1;
    }

    @media (max-width: 1020px){
      .menu-toggle{display:inline-flex; align-items:center; justify-content:center}
      .nav-links{
        position:absolute; left:12px; right:12px; top:calc(100% + 8px);
        flex-direction:column; align-items:stretch; gap:.15rem; padding:.6rem;
        background:rgba(255,255,255,.96); border:1px solid rgba(255,255,255,.9); border-radius:20px;
        box-shadow:0 18px 40px rgba(0,0,0,.14);
        opacity:0; visibility:hidden; transform:translateY(-8px); transition:.2s;
      }
      .nav-links.open{opacity:1; visibility:visible; transform:none}
      .nav-btn{padding:.75rem 1rem; border-radius:14px}
      .nav-sep{display:none}
      .nav-btn.logout{margin-top:.3rem; justify-content:center}
    }
    @media (max-width: 420px){ .brand-tag{display:none} .brand-name{font-size:1.2rem} }

    /* ===== KONTEN HALAMAN PAKET ===== */
    .page{position:relative; z-index:1; max-width:1300px; margin:0 auto; padding:1.2rem 1rem 3rem}

    .hero-saf {
        border-radius: 28px;
        padding: 2.6rem 1.5rem;
        text-align: center;
        background: rgba(255, 255, 255, .55);
        backdrop-filter: blur(12px) saturate(140%);
        -webkit-backdrop-filter: blur(12px) saturate(140%);
        border: 1px solid rgba(255, 255, 255, .75);
        box-shadow: 0 10px 32px rgba(0, 0, 0, .1);
        animation: naik .6s ease both;
    }
    .hero-saf .kecil { letter-spacing: .3em; font-size: .75rem; color: var(--rose); font-weight: 700; text-transform: uppercase; }
    .hero-saf h2 { font-family: 'Playfair Display', serif; font-weight: 700; color: var(--plum); font-size: 2.3rem; margin: .5rem 0 .6rem; }
    .hero-saf p { max-width: 540px; margin: 0 auto 1.4rem; color: #5d544a; }

    .btn-rose{
      background:linear-gradient(135deg,var(--rose),var(--rose-dark)); color:#fff; border:0;
      border-radius:10px; padding:.55rem 1.2rem; font-weight:700; font-size:.9rem; text-decoration:none;
      display:inline-flex; align-items:center; justify-content:center; gap:.4rem;
      box-shadow:0 4px 10px rgba(162,64,95,.3);
    }
    .btn-rose:hover{color:#fff; filter:brightness(1.07)}
    .btn-line{
      background:#fff; color:var(--rose); border:1px solid var(--rose); border-radius:10px;
      padding:.55rem 1.2rem; font-weight:700; font-size:.9rem; text-decoration:none;
      display:inline-flex; align-items:center; justify-content:center; gap:.4rem;
    }
    .btn-line:hover{background:#fff6f8; color:var(--rose-dark)}
    .btn-outline-saf{
      background:transparent; color:var(--green-dark); border:1px solid rgba(47,82,64,.35); border-radius:999px;
      font-weight:700; text-decoration:none; display:inline-block;
    }
    .btn-outline-saf:hover{background:rgba(255,255,255,.8); color:var(--rose-dark)}

    .judul-section {
        display: table; margin: 2rem auto 1.4rem; padding: .8rem 2.4rem;
        text-align: center;
        background: rgba(255, 255, 255, .55);
        backdrop-filter: blur(12px) saturate(140%);
        -webkit-backdrop-filter: blur(12px) saturate(140%);
        border: 1px solid rgba(255, 255, 255, .75);
        box-shadow: 0 10px 32px rgba(0, 0, 0, .1);
        border-radius: 999px;
    }
    .judul-section h3 { font-family: 'Playfair Display', serif; font-size: 1.55rem; margin: 0; color: var(--plum); }
    .judul-section span { color: var(--muted); font-size: .88rem; }

    .paket-grid-wrap {
        max-width: 1100px;
        margin: 0 auto;
    }

    /* ===== KARTU PAKET (horizontal: foto kiri, isi paket kanan) ===== */
    .pk {
        display: grid; grid-template-columns: 42% 1fr; height: 100%;
        text-decoration: none; color: inherit; overflow: hidden;
        background: rgba(255, 255, 255, .66);
        backdrop-filter: blur(12px) saturate(140%);
        -webkit-backdrop-filter: blur(12px) saturate(140%);
        border: 1px solid rgba(255, 255, 255, .85);
        border-radius: 24px;
        box-shadow: 0 10px 28px rgba(0, 0, 0, .12);
        transition: transform .25s, box-shadow .25s;
        animation: naik .6s ease both;
    }
    .pk:hover { transform: translateY(-5px); box-shadow: 0 18px 34px rgba(0, 0, 0, .18); color: inherit; }
    .pk-img { position: relative; min-height: 250px; background: rgba(233, 227, 218, .8); overflow: hidden; }
    .pk-img img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .5s; }
    .pk:hover .pk-img img { transform: scale(1.07); }
    .pk-kosong { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: .85rem; color: var(--muted); }
    .pk-tags { position: absolute; top: .7rem; left: .7rem; display: flex; flex-direction: column; align-items: flex-start; gap: .35rem; }
    .pk-tag {
        display: inline-flex; align-items: center; gap: .3rem; padding: .22rem .7rem; border-radius: 999px;
        font-size: .7rem; font-weight: 700; letter-spacing: .03em;
        background: rgba(255, 255, 255, .92); color: var(--sage-ink); box-shadow: 0 3px 8px rgba(0, 0, 0, .12);
    }
    .pk-tag.hemat { background: linear-gradient(135deg, var(--rose), var(--rose-dark)); color: #fff; }

    .pk-body { display: flex; flex-direction: column; padding: 1.15rem 1.3rem 1.2rem; min-width: 0; }
    .pk-title { font-family: 'Playfair Display', serif; font-weight: 700; color: var(--plum); font-size: 1.22rem; line-height: 1.25; margin: 0 0 .35rem; }
    .pk-desc {
        font-size: .84rem; color: var(--muted); line-height: 1.5; margin: 0 0 .8rem;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .pk-isi { list-style: none; margin: 0 0 1rem; padding: .7rem .85rem; border-radius: 16px; background: var(--sage-light); border: 1px solid rgba(61, 93, 75, .12); }
    .pk-isi li { display: flex; align-items: center; gap: .55rem; font-size: .82rem; color: var(--sage-ink); padding: .18rem 0; }
    .pk-isi li i { color: var(--rose-dark); font-size: .95rem; width: 1.1rem; text-align: center; flex: none; }
    .pk-isi li span { color: var(--muted); }
    .pk-isi li b { font-weight: 700; margin-left: auto; text-align: right; color: var(--plum); }
    .pk-foot { margin-top: auto; display: flex; align-items: center; justify-content: space-between; gap: .75rem; flex-wrap: wrap; }
    .pk-harga small { display: block; font-size: .68rem; letter-spacing: .12em; text-transform: uppercase; color: var(--muted); font-weight: 700; }
    .pk-harga strong { font-family: 'Playfair Display', serif; font-size: 1.35rem; color: var(--rose-dark); }
    .pk-btn {
        display: inline-flex; align-items: center; gap: .4rem; padding: .5rem 1.15rem; border-radius: 999px;
        background: linear-gradient(135deg, var(--rose), var(--rose-dark)); color: #fff; font-weight: 700; font-size: .84rem;
        box-shadow: 0 6px 14px rgba(162, 64, 95, .28); transition: transform .2s, filter .2s;
    }
    .pk:hover .pk-btn { filter: brightness(1.07); }
    .pk:hover .pk-btn i { transform: translateX(3px); }
    .pk-btn i { transition: transform .2s; }

    @media (max-width: 575.98px) {
        .pk { grid-template-columns: 1fr; }
        .pk-img { min-height: 0; height: 230px; }
    }

    .tentang-saf {
        margin-top: 2.5rem; padding: 2rem 1.5rem; border-radius: 22px;
        background: rgba(255, 255, 255, .62);
        backdrop-filter: blur(12px) saturate(140%);
        -webkit-backdrop-filter: blur(12px) saturate(140%);
        border: 1px solid rgba(255, 255, 255, .75);
        box-shadow: 0 10px 32px rgba(0, 0, 0, .1);
        display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; align-items: center;
    }
    .tentang-saf h3 { font-family: 'Playfair Display', serif; color: var(--plum); font-size: 1.55rem; margin-bottom: .4rem; }
    .tentang-saf p { color: #5d544a; margin: 0; line-height: 1.6; }

    @keyframes naik { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
    @media (max-width: 768px) {
        .tentang-saf { grid-template-columns: 1fr; }
        .hero-saf h2 { font-size: 1.8rem; }
    }
  </style>
</head>
<body>

  <div id="leaves" aria-hidden="true"></div>

  {{-- HEADER / NAVIGASI (sama persis dengan /catalog) --}}
  <header class="topbar">
    <div class="inner">
      <a href="{{ route('shop.catalog') }}" class="brand" aria-label="Saflorist - beranda katalog">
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
        <a href="{{ url('/paket') }}"          class="nav-btn {{ request()->is('paket*') ? 'active' : '' }}"><i class="bi bi-box2-heart"></i>Paket</a>
        <a href="{{ url('/catalog') }}"        class="nav-btn {{ request()->is('catalog*') ? 'active' : '' }}"><i class="bi bi-grid"></i>Katalog</a>
        <a href="{{ route('custom.create') }}" class="nav-btn {{ request()->routeIs('custom.*') ? 'active' : '' }}"><i class="bi bi-brush"></i>Buat Custom</a>
        @auth
          <a href="{{ url('/orders') }}"         class="nav-btn {{ request()->is('orders*') ? 'active' : '' }}"><i class="bi bi-receipt"></i>Riwayat Pesanan</a>
          <a href="{{ url('/profile') }}"        class="nav-btn {{ request()->is('profile*') ? 'active' : '' }}"><i class="bi bi-person"></i>Profil</a>
          <span class="nav-sep" aria-hidden="true"></span>
          <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf 
            <button type="submit" class="nav-btn logout"><i class="bi bi-box-arrow-right"></i>Keluar</button>
          </form>
        @else
          <span class="nav-sep" aria-hidden="true"></span>
          <a href="{{ route('login') }}"    class="nav-btn logout"><i class="bi bi-box-arrow-in-right"></i>Masuk</a>
          <a href="{{ route('register') }}" class="nav-btn active"><i class="bi bi-person-plus"></i>Daftar</a>
        @endauth
      </nav>
    </div>
  </header>

  <main class="page">

    {{-- HERO + BUTTON MENUJU KATALOG --}}
    <section class="hero-saf">
        <div class="kecil">Saflorist Kediri</div>
        <h2>Buket Cantik untuk Setiap Momen</h2>
        <p>Dirangkai dengan sepenuh hati. Pilih paket siap pesan, jelajahi katalog buket, atau buat buket sesuai keinginan dan budget-mu.</p>
    </section>

    {{-- DAFTAR PAKET --}}
    <div class="judul-section" id="paket">
        <h3>Paket Populer</h3>
        <span>Pilih buket custom yang paling cocok untukmu</span>
    </div>

    @php
        // paket termurah diberi label "Paling Hemat"
        $termurah = method_exists($packages, 'getCollection')
            ? $packages->getCollection()->min('price')
            : collect($packages)->min('price');
    @endphp

    <div class="paket-grid-wrap">
        <div class="row g-3 justify-content-center">
            @forelse ($packages as $package)
                @php
                    $imageMap = [
                        'Buket Mawar Merah Edisi Ulang Tahun' => 'paket-4.jpeg',
                        'Buket Boneka Biru'                  => 'paket-5.jpeg',
                        'Buket Mawar Lily'                   => 'paket-6.jpeg',
                        'Buket Campuran Camilan'             => 'paket-7.jpeg',
                        'Buket Musim Gugur'                  => 'paket-8.jpeg',
                        'Buket Kalem'                        => 'paket-9.jpeg',
                        'Buket Bunga Kering Edelweiss'       => 'paket-10.jpeg',
                        'Buket Susu Ultra Milk'              => 'paket-11.jpeg',
                        'Buket Thumbelina'                   => 'paket-12.jpeg',
                        'Kotak Paket Boneka'                 => 'paket-13.jpeg',
                        'Buket Uang'                         => 'paket-14.jpeg',
                        'Buket Rokok dan Kopi'               => 'paket-15.jpeg',
                    ];
                    $fileName = $imageMap[$package->name] ?? ('paket-' . $package->id . '.jpeg');
                    $img = 'images/paket/' . $fileName;

                    // isi paket: hanya baris yang datanya ada
                    $isi = array_filter([
                        ['bi-flower2',  'Bunga',        $package->flower_type ?? null],
                        ['bi-gift',     'Kertas',       $package->paper ?? null],
                        ['bi-palette',  'Warna kertas', $package->paper_color ?? null],
                        ['bi-rulers',   'Ukuran',       $package->size ?? null],
                    ], fn ($r) => filled($r[2]));
                @endphp
                <div class="col-lg-6 col-12">
                    <a href="{{ route('packages.show', $package) }}" class="pk">
                        <div class="pk-img">
                            @if (file_exists(public_path($img)))
                                <img src="{{ asset($img) }}" alt="{{ $package->name }}" loading="lazy">
                            @else
                                <div class="pk-kosong">Foto belum tersedia</div>
                            @endif
                            <div class="pk-tags">
                                @if (filled($package->size))
                                    <span class="pk-tag"><i class="bi bi-rulers"></i>{{ $package->size }}</span>
                                @endif
                                @if ($termurah !== null && (int) $package->price === (int) $termurah)
                                    <span class="pk-tag hemat"><i class="bi bi-stars"></i>Paling Hemat</span>
                                @endif
                            </div>
                        </div>

                        <div class="pk-body">
                            <h6 class="pk-title">{{ $package->name }}</h6>
                            @if (filled($package->description))
                                <p class="pk-desc">{{ $package->description }}</p>
                            @endif

                            @if (count($isi))
                                <ul class="pk-isi">
                                    @foreach ($isi as [$ikon, $label, $nilai])
                                        <li><i class="bi {{ $ikon }}"></i><span>{{ $label }}</span><b>{{ $nilai }}</b></li>
                                    @endforeach
                                </ul>
                            @endif

                            <div class="pk-foot">
                                <div class="pk-harga">
                                    <small>Harga paket</small>
                                    <strong>Rp {{ number_format($package->price, 0, ',', '.') }}</strong>
                                </div>
                                <span class="pk-btn">Pesan Paket <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12"><p class="text-center meta">Belum ada paket.</p></div>
            @endforelse
        </div>
    </div>

    {{-- TENTANG --}}
    <section class="tentang-saf">
        <div>
            <h3>Tentang Saflorist</h3>
            <p>Saflorist menyediakan bunga fresh, bunga artifisial, dan bunga pita satin untuk wisuda, hadiah, hingga momen spesial lainnya.</p>
        </div>
        <div>
            <h3>Pesan Mudah</h3>
            <p>Pilih paket atau buat buket custom, isi jadwal dan kartu ucapan, bayar lewat QRIS, lalu pantau pesananmu di halaman Riwayat Pesanan.</p>
        </div>
    </section>

  </main>

  <script>
    (function () {
      var box = document.getElementById('leaves');
      if (!box) return;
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
    })();

    (function () {
      var btn = document.getElementById('menuToggle');
      var menu = document.getElementById('navLinks');
      if (!btn || !menu) return;
      function setOpen(open) {
        menu.classList.toggle('open', open);
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        btn.querySelector('i').className = open ? 'bi bi-x-lg' : 'bi bi-list';
      }
      btn.addEventListener('click', function (e) { e.stopPropagation(); setOpen(!menu.classList.contains('open')); });
      document.addEventListener('click', function (e) { if (!menu.contains(e.target)) setOpen(false); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
    })();
  </script>
</body>
</html>