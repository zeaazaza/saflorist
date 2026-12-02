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
    }
    *{box-sizing:border-box}
    body{
      margin:0; font-family:'Lato',sans-serif; color:#3b332b; min-height:100vh;
      /* GANTI path gambar ini dengan background yang dipakai halaman /paket */
      background:
        linear-gradient(rgba(255,255,255,.25), rgba(255,255,255,.25)),
        url("{{ asset('images/bg-bunga.jpg') }}") center/cover fixed no-repeat,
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
    .leaf::after{ /* tulang daun */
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

    /* ===== HEADER HIJAU ===== */
    .topbar{
      position:sticky; top:0; z-index:20; background:var(--green);
      box-shadow:0 4px 14px rgba(0,0,0,.18);
    }
    .topbar .inner{
      max-width:1300px; margin:0 auto; padding:.7rem 1rem;
      display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:.6rem;
    }
    .brand{display:flex; align-items:center; gap:.9rem; text-decoration:none}
    .brand img{width:50px; height:50px; border-radius:8px; background:#fff; object-fit:contain; padding:3px}
    .brand span{font-family:'Playfair Display',serif; font-weight:700; font-size:1.4rem; color:#fff}
    .nav-btn{
      display:inline-block; background:#fff; color:var(--green); border:0; border-radius:6px;
      padding:.35rem .8rem; font-size:.85rem; font-weight:700; text-decoration:none; cursor:pointer;
      transition:.15s;
    }
    .nav-btn:hover{background:#f3e6ea; color:var(--rose-dark)}
    .nav-btn.active{background:var(--rose); color:#fff}

    /* ===== KONTEN ===== */
    .page{position:relative; z-index:1; max-width:1300px; margin:0 auto; padding:1.2rem 1rem 3rem}

    .glass{
      background:rgba(255,255,255,.45);
      backdrop-filter:blur(12px) saturate(140%);
      -webkit-backdrop-filter:blur(12px) saturate(140%);
      border:1px solid rgba(255,255,255,.7);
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
      background:rgba(255,255,255,.55);
      backdrop-filter:blur(10px); -webkit-backdrop-filter:blur(10px);
      border:1px solid rgba(255,255,255,.75);
      box-shadow:0 8px 22px rgba(0,0,0,.12);
      transition:transform .25s, box-shadow .25s;
    }
    .p-card:hover{transform:translateY(-6px); box-shadow:0 16px 30px rgba(0,0,0,.18)}
    .p-img{
      aspect-ratio:1/1; background:rgba(233,227,218,.8);
      display:flex; align-items:center; justify-content:center; font-size:3.5rem; color:var(--rose);
    }
    .p-img img{width:100%; height:100%; object-fit:cover}
    .p-body{padding:.9rem .8rem 1rem; text-align:center; display:flex; flex-direction:column; gap:.35rem; flex:1}
    .p-name{font-family:'Playfair Display',serif; font-weight:700; font-size:1rem; margin:0; color:#2f2a25}
    .p-meta{font-size:.8rem; color:#6f665c}
    .p-price{align-self:center; background:#fde3ea; color:#b0405f; font-weight:700; font-size:.82rem; padding:.15rem .9rem; border-radius:999px}
    .p-sold{font-size:.75rem; color:#7f766b}
    .badge-ready{background:#dff3e5; color:#2f7a4a; border-radius:999px; font-size:.7rem; padding:.1rem .6rem}
    .p-actions{margin-top:auto; padding-top:.6rem}

    .pagination{--bs-pagination-active-bg:var(--rose); --bs-pagination-active-border-color:var(--rose); --bs-pagination-color:var(--rose-dark)}
  </style>
</head>
<body>

  {{-- Daun jatuh --}}
  <div id="leaves" aria-hidden="true"></div>

  {{-- HEADER / NAVIGASI --}}
  <header class="topbar">
    <div class="inner">
      <a href="{{ url('/paket') }}" class="brand">
        {{-- GANTI path logo sesuai punyamu --}}
        <img src="{{ asset('images/logo.png') }}" alt="Saflorist">
        <span>Katalog Buket</span>
      </a>

      <nav class="d-flex flex-wrap gap-2 align-items-center">
        <a href="{{ url('/paket') }}"          class="nav-btn {{ request()->is('paket*') ? 'active' : '' }}">Paket</a>
        <a href="{{ url('/catalog') }}"        class="nav-btn {{ request()->is('catalog*') ? 'active' : '' }}">Katalog</a>
        <a href="{{ route('custom.create') }}" class="nav-btn {{ request()->routeIs('custom.*') ? 'active' : '' }}">Buat Custom</a>
        <a href="{{ url('/orders') }}"         class="nav-btn {{ request()->is('orders*') ? 'active' : '' }}">Riwayat Pesanan</a>
        <a href="{{ url('/profile') }}"        class="nav-btn {{ request()->is('profile*') ? 'active' : '' }}">Profil</a>
        <form method="POST" action="{{ route('logout') }}" class="d-inline m-0">
          @csrf
          <button type="submit" class="nav-btn">Keluar</button>
        </form>
      </nav>
    </div>
  </header>

  <main class="page">

    {{-- HERO + FILTER --}}
    <section class="hero glass">
      <div class="eyebrow">Saflorist Kediri</div>
      <h1>Katalog Buket</h1>
      <p>Temukan buket favoritmu. Cari berdasarkan nama atau pilih kategori yang kamu suka.</p>

      <form method="GET" action="{{ url('/catalog') }}" class="filter row g-2">
        <div class="col-md-5">
          <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari buket...">
        </div>
        <div class="col-md-4">
          <select name="category" class="form-select">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)
              <option value="{{ $c->slug }}" @selected(request('category') == $c->slug)>{{ $c->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
          <button type="submit" class="btn-rose flex-fill">Cari</button>
          @if (request('q') || request('category'))
            <a href="{{ url('/catalog') }}" class="btn-line">Reset</a>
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
      <div class="row g-4 justify-content-center">
        @foreach ($products as $p)
          <div class="col-12 col-sm-6 col-lg-3">
            <article class="p-card">

              <div class="p-img">
                @if ($p->image_path)
                  <img src="{{ asset('storage/' . $p->image_path) }}" alt="{{ $p->name }}">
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

                @if (isset($p->price))
                  <span class="p-price">Rp {{ number_format($p->price, 0, ',', '.') }}</span>
                @endif

                @if ($p->sold_count > 0)
                  <div class="p-sold">Terjual {{ $p->sold_count }}</div>
                @endif

                <div class="p-actions">
                  <a href="{{ route('shop.order.create', ['product' => $p->slug]) }}" class="btn-rose w-100">Pesan</a>  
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
        <a href="{{ url('/catalog') }}" class="btn-line">Lihat semua buket</a>
      </div>
    @endif

  </main>

  <script>
    // Membuat daun jatuh hijau dengan ukuran, kecepatan, dan posisi acak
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
  </script>
</body>
</html>