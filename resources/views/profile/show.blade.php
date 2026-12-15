<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profil - Saflorist</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

  <style>
    :root{ --rose:#c2577a; --rose-dark:#a2405f; --plum:#4a3b2f; --sage-ink:#3d5d4b; }
    body{
      margin:0; font-family:'Lato',sans-serif; color:#3b332b; min-height:100vh;
      background:
        linear-gradient(rgba(255,255,255,.22), rgba(255,255,255,.22)),
        url("{{ asset('images/bgPelanggan.jpg') }}") center/cover fixed no-repeat,
        #e9d9d9;
    }
    .topbar{max-width:760px; margin:14px auto 0; padding:0 12px}
    .topbar .inner{
      display:flex; align-items:center; justify-content:space-between; gap:.6rem; flex-wrap:wrap;
      padding:.5rem .7rem; border-radius:22px;
      background:linear-gradient(120deg, rgba(228,239,232,.94), rgba(207,224,213,.94));
      border:1px solid rgba(255,255,255,.8); box-shadow:0 10px 28px rgba(61,93,75,.16);
    }
    .brand{font-family:'Playfair Display',serif; font-weight:700; letter-spacing:.06em; color:#2f4a3b; text-decoration:none; text-transform:uppercase}
    .nav-btn{
      display:inline-flex; align-items:center; gap:.4rem; border:0; background:transparent; color:var(--sage-ink);
      border-radius:999px; padding:.45rem .85rem; font-size:.86rem; font-weight:700; text-decoration:none; cursor:pointer;
    }
    .nav-btn:hover{background:rgba(255,255,255,.75); color:var(--rose-dark)}
    .nav-btn.logout{background:rgba(255,255,255,.65); border:1px solid rgba(61,93,75,.2)}

    .page{max-width:760px; margin:1.2rem auto 3rem; padding:0 12px}
    .glass{
      background:rgba(255,255,255,.6); backdrop-filter:blur(12px); -webkit-backdrop-filter:blur(12px);
      border:1px solid rgba(255,255,255,.8); box-shadow:0 10px 32px rgba(0,0,0,.1); border-radius:24px; padding:1.6rem;
    }
    h1{font-family:'Playfair Display',serif; color:var(--plum); font-size:1.8rem; margin:0 0 1rem}
    .form-control{border-radius:10px; border:1px solid rgba(0,0,0,.12); background:rgba(255,255,255,.9)}
    .form-control[readonly]{background:rgba(240,236,230,.8)}
    label{font-weight:700; font-size:.85rem; margin-bottom:.25rem}
    .btn-rose{
      background:linear-gradient(135deg,var(--rose),var(--rose-dark)); color:#fff; border:0; border-radius:10px;
      padding:.6rem 1.4rem; font-weight:700; box-shadow:0 4px 10px rgba(162,64,95,.3);
    }
    .btn-rose:hover{color:#fff; filter:brightness(1.07)}
    .chip{display:inline-block; background:#fde3ea; color:#b0405f; font-weight:700; font-size:.85rem; padding:.2rem .9rem; border-radius:999px}
    .box{background:rgba(255,255,255,.7); border-radius:16px; padding:1rem 1.1rem; margin-bottom:1rem}
  </style>
</head>
<body>

  <header class="topbar">
    <div class="inner">
      <a href="{{ route('shop.catalog') }}" class="brand">Saflorist</a>
      <div class="d-flex flex-wrap gap-1">
        <a href="{{ route('shop.catalog') }}" class="nav-btn"><i class="bi bi-grid"></i>Katalog</a>
        <a href="{{ route('history.index') }}" class="nav-btn"><i class="bi bi-receipt"></i>Riwayat Pesanan</a>
        <form method="POST" action="{{ route('logout') }}" class="m-0">
          @csrf
          <button type="submit" class="nav-btn logout"><i class="bi bi-box-arrow-right"></i>Keluar</button>
        </form>
      </div>
    </div>
  </header>

  <main class="page">
    <div class="glass">
      <h1>Profil Saya</h1>

      @if (session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
      @endif
      @if ($errors->any())
        <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
      @endif

      <div class="box d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span>Saldo kredit DP</span>
        <span class="chip">Rp {{ number_format($user->dp_credit ?? 0, 0, ',', '.') }}</span>
      </div>

      @if ($order)
        <div class="box">
          <div class="small text-muted mb-1">Pesanan terakhir</div>
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
              <strong>{{ $order->code ?? '#'.$order->id }}</strong>
              <span class="chip ms-1">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
            </div>
            <a href="{{ route('orders.show', $order) }}" class="nav-btn">Lihat detail <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      @endif

      <form action="{{ route('profile.update') }}" method="POST" class="row g-3">
        @csrf
        @method('PUT')

        <div class="col-12">
          <label for="name">Nama</label>
          <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label for="email">Email</label>
          <input id="email" type="email" value="{{ $user->email }}" class="form-control" readonly>
        </div>
        <div class="col-md-6">
          <label for="phone">No. WhatsApp</label>
          <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" placeholder="08xxxxxxxxxx">
        </div>
        <div class="col-12">
          <label for="address">Alamat</label>
          <textarea id="address" name="address" rows="3" class="form-control" placeholder="Alamat pengiriman">{{ old('address', $user->address) }}</textarea>
        </div>
        <div class="col-12">
          <button type="submit" class="btn-rose">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </main>
</body>
</html>