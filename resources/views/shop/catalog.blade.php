<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Katalog Buket - Saflorist</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --green:#2f5240;
      --rose:#c2577a;
      --rose-dark:#a2405f;
      --plum:#4a3b2f;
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

    /* ===== NAVBAR (melayang, hijau sage lembut) ===== */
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

    /* ===== KONTEN ===== */
    .page{position:relative; z-index:1; max-width:1300px; margin:0 auto; padding:1.2rem 1rem 3rem}

    .glass{
      background:rgba(255,255,255,.55);
      backdrop-filter:blur(12px) saturate(140%);
      -webkit-backdrop-filter:blur(12px) saturate(140%);
      border:1px solid rgba(255,255,255,.75);
      box-shadow:0 10px 32px rgba(0,0,0,.1);
    }
    .hero{border-radius:28px; padding:2.4rem 1.5rem; text-align:center}
    .eyebrow{letter-spacing:.3em; font-size:.75rem; color:var(--rose); text-transform:uppercase}
    .hero h1{font-family:'Playfair Display',serif; font-weight:700; color:var(--plum); margin:.5rem 0; font-size:2.3rem}
    .hero p{color:#5d544a; max-width:520px; margin:0 auto 1.3rem}
    .filter{max-width:760px; margin:0 auto}
    .filter .form-control,.filter .form-select{border-radius:10px; border:1px solid rgba(0,0,0,.12); background:rgba(255,255,255,.85)}

    .section-pill{
      display:table; margin:2rem auto 1.4rem; text-align:center;
      border-radius:999px; padding:.8rem 2.4rem;
    }
    .section-pill h2{font-family:'Playfair Display',serif; font-size:1.55rem; margin:0; color:var(--plum)}
    .section-pill small{color:#6f665c}

    .btn-rose{
      background:linear-gradient(135deg,var(--rose),var(--rose-dark)); color:#fff; border:0;
      border-radius:10px; padding:.5rem 1.1rem; font-weight:700; font-size:.9rem; text-decoration:none;
      display:inline-block; text-align:center; box-shadow:0 4px 10px rgba(162,64,95,.3);
    }
    .btn-rose:hover{color:#fff; filter:brightness(1.07)}
    .btn-line{
      background:#fff; color:var(--rose); border:1px solid var(--rose); border-radius:10px;
      padding:.5rem 1.1rem; font-size:.9rem; text-decoration:none; display:inline-block;
    }

    /* ===== KARTU PRODUK (kaca) ===== */
    .p-card{
      border-radius:18px; overflow:hidden; height:100%; display:flex; flex-direction:column;
      background:rgba(255,255,255,.62);
      backdrop-filter:blur(10px); -webkit-backdrop-filter:blur(10px);
      border:1px solid rgba(255,255,255,.8);
      box-shadow:0 8px 22px rgba(0,0,0,.12);
      transition:transform .25s, box-shadow .25s;
    }
    .p-card:hover{transform:translateY(-6px); box-shadow:0 16px 30px rgba(0,0,0,.18)}
    .p-img{
      aspect-ratio:4/5; background:rgba(233,227,218,.8); overflow:hidden;
      display:flex; align-items:center; justify-content:center; font-size:3.5rem; color:var(--rose);
    }
    /* foto selalu memenuhi kotak (tanpa pita abu di sisi); fokus agak ke atas supaya buket tidak terpotong */
    .p-img img{width:100%; height:100%; max-width:none; object-fit:cover !important; object-position:center 35%; display:block}
    .p-body{padding:.9rem .8rem 1rem; text-align:center; display:flex; flex-direction:column; gap:.35rem; flex:1}
    .p-name{font-family:'Playfair Display',serif; font-weight:700; font-size:1rem; margin:0; color:#2f2a25}
    .p-meta{font-size:.8rem; color:#6f665c}
    .p-price{align-self:center; background:#fde3ea; color:#b0405f; font-weight:700; font-size:.82rem; padding:.15rem .9rem; border-radius:999px}
    .p-sold{font-size:.75rem; color:#7f766b}
    .badge-ready{background:#dff3e5; color:#2f7a4a; border-radius:999px; font-size:.7rem; padding:.1rem .6rem}
    .p-actions{margin-top:auto; padding-top:.6rem}

    .pagination{--bs-pagination-active-bg:var(--rose); --bs-pagination-active-border-color:var(--rose); --bs-pagination-color:var(--rose-dark)}
  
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
        color: #a2405f; font-weight: 700; font-size: .88rem; box-shadow: 0 2px 8px rgba(176,74,104,.14);
        transition: background .2s, color .2s, transform .15s, box-shadow .2s;
    }
    .pagination .page-link:hover { background: #fff; color: #7e2f48; transform: translateY(-2px); box-shadow: 0 6px 14px rgba(176,74,104,.22); }
    .pagination .page-link:focus { box-shadow: 0 0 0 .2rem rgba(176,74,104,.25); }
    .pagination .page-item.active .page-link { background: linear-gradient(135deg, #c95f7e, #b04a68); color: #fff; box-shadow: 0 6px 14px rgba(176,74,104,.38); }
    .pagination .page-item.disabled .page-link { opacity: .45; background: rgba(255,255,255,.6); box-shadow: none; transform: none; }
</style>
</head>
<body>

  {{-- Daun jatuh --}}
  <div id="leaves" aria-hidden="true"></div>

  {{-- HEADER / NAVIGASI --}}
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
        <a href="{{ route('shop.catalog') }}"  class="nav-btn {{ request()->routeIs('shop.*') ? 'active' : '' }}"><i class="bi bi-grid"></i>Katalog</a>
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

    {{-- HERO + FILTER --}}
    <section class="hero glass">
      <div class="eyebrow">Saflorist Kediri</div>
      <h1>Katalog Buket</h1>
      <p>Temukan buket favoritmu. Cari berdasarkan nama atau pilih kategori yang kamu suka.</p>

      <form method="GET" action="{{ route('shop.catalog') }}" class="filter row g-2">
        <div class="col-md-5">
          <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari buket...">
        </div>
        <div class="col-md-4">
          <select name="category" class="form-select">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)
              {{-- disembunyikan dari dropdown (produknya tetap tampil di "Semua kategori") --}}
              @continue($c->slug === 'bouquet-artificial')
              <option value="{{ $c->slug }}" @selected(request('category') == $c->slug)>{{ $c->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
          <button type="submit" class="btn-rose flex-fill">Cari</button>
          @if (request('q') || request('category'))
            <a href="{{ route('shop.catalog') }}" class="btn-line">Reset</a>
          @endif
        </div>
      </form>
    </section>

    {{-- JUDUL SECTION --}}
    <div class="section-pill glass">
      <h2>Semua Buket</h2>
      <small>Pilih buket yang paling cocok untukmu</small>
    </div>

{{-- GRID PRODUK --}}
    @if ($products->count())
      @php
        $photoByName = [
            'royal gleam'           => 'royal-gleam.jpg',
            'satin ruffle'          => 'satin-ruffle.jpg',
            'royal red bloom'       => 'royal-red-bloom.jpg',
            'aurielle'              => 'aurielle.jpg',
            'floral confetti'       => 'floral-confetti.jpg',
            'sun flower bouquet'    => 'sun-flower-bouquet.jpg',
            'bloom box'             => 'bloom-box.jpg',
            'flower box pelantikan' => 'flower-box-pelantikan.jpg',
            'teddy bloom bag'       => 'teddy-bloom-bag.jpg',
            "bear fleur d'amour"    => 'bear-fleur-damour.jpg',
            'teddy bloom'           => 'teddy-bloom.jpg',
            'misty bloom'           => 'misty-bloom.jpg',
            'simple graduation'     => 'simple-graduation.jpg',
            'graduation royale'     => 'graduation-royale.jpg',
            'pinky graduation'      => 'pinky-graduation.jpg',
            'satin single rich'     => 'satin-single-rich.jpg',
            'crimson treasure'      => 'crimson-treasure.jpg',
            'green wealth bloom'    => 'green-wealth-bloom.jpg',
            'large snack mix'       => 'large-snack-mix.jpg',
            'snack tart'            => 'snack-tart.jpg',
            'milky way bouquet'     => 'milky-way-bouquet.jpg',
        ];
      @endphp

      <div class="row g-4 justify-content-center">
        @foreach ($products as $p)
          @php
            $pImage = $p->image ?? $p->image_path;
            $pPrice = $p->price_start ?? $p->price;
            $orderUrl = \Illuminate\Support\Facades\Route::has('shop.order.create')
                ? route('shop.order.create', $p)
                : route('custom.create', ['produk' => $p->slug]);

            // Cari foto di public/images/katalog: nama produk (map di atas), lalu slug nama, lalu slug produk.
            // Hanya dipakai kalau filenya benar-benar ada, jadi tidak ada gambar rusak.
            $key    = strtolower(trim($p->name));
            $imgSrc = null;
            $files  = [];
            if (!empty($photoByName[$key])) {
                $files[] = $photoByName[$key];
            }
            foreach (array_unique(array_filter([\Illuminate\Support\Str::slug($p->name), $p->slug])) as $base) {
                foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                    $files[] = $base . '.' . $ext;
                }
            }
            foreach ($files as $f) {
                if (is_file(public_path('images/katalog/' . $f))) {
                    $imgSrc = asset('images/katalog/' . $f);
                    break;
                }
            }

            // Cadangan: kolom products.image dari upload admin.
            // Cek di public/ dulu, lalu di storage/app/public (disajikan lewat route /storage).
            if (!$imgSrc && !empty($pImage)) {
                $clean = ltrim($pImage, '/');
                $sp    = preg_replace('#^storage/#', '', $clean);

                if (is_file(public_path($clean))) {
                    $imgSrc = asset($clean);
                } elseif (is_file(storage_path('app/public/' . $sp))) {
                    $imgSrc = asset('storage/' . $sp);
                }
            }
          @endphp
          <div class="col-12 col-sm-6 col-lg-3">
            <article class="p-card">

              <div class="p-img">
                @if ($imgSrc)
                  <img src="{{ $imgSrc }}" alt="{{ $p->name }}">
                @else
                  <i class="bi bi-{{ $p->category->icon ?? 'flower1' }}" aria-hidden="true"></i>
                @endif
              </div>

              <div class="p-body">
                <h3 class="p-name">{{ $p->name }}</h3>

                <div class="p-meta">
                  {{ $p->category->name ?? 'Buket' }}
                  @if ($p->is_ready) · <span class="badge-ready">Ready</span> @endif
                </div>

                @if (! is_null($pPrice))
                  <span class="p-price">Mulai Rp {{ number_format($pPrice, 0, ',', '.') }}</span>
                @endif

                @if ($p->sold_count > 0)
                  <div class="p-sold">Terjual {{ $p->sold_count }}</div>
                @endif

                <div class="p-actions">
                  <a href="{{ $orderUrl }}" class="btn-rose w-100">
                    @auth Pesan @else <i class="bi bi-lock-fill me-1"></i>Masuk &amp; Pesan @endauth
                  </a>
                </div>
              </div>

            </article>
          </div>
        @endforeach
      </div>

      <div class="mt-5 d-flex justify-content-center">
        {{ $products->links('pagination::bootstrap-5') }}
      </div>

    @else
      <div class="hero glass mt-3">
        <i class="bi bi-search fs-1" style="color:var(--rose)"></i>
        <p class="mb-1 mt-2 fw-bold">Belum ada buket yang cocok</p>
        <p class="small mb-3">Coba kata kunci atau kategori lain.</p>
        <a href="{{ route('shop.catalog') }}" class="btn-line">Lihat semua buket</a>
      </div>
    @endif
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
  {{-- tombol WhatsApp admin (juga untuk tamu) --}}
  @include('partials.wa-float')
</body>
</html>