<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Saflorist')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/splash.css') }}">

    <style>
        /* ===== Color palette (sama dengan halaman login) ===== */
        :root {
            --primary-pink: #D36B7A;
            --primary-pink-dark: #c25a69;
            --light-pink: #FDF5F6;
            --soft-pink: #FCE8EB;
            --mid-pink: #F5C8D0;
            --dark-green: #2C4C3B;
            --text-gray: #6c757d;
            --border-soft: #e0e0e0;

            /* Versi RGB dari warna utama (untuk bayangan & fokus).
               Kalau ganti --primary-pink / --dark-green, ganti ini juga. */
            --pink-rgb: 211, 107, 122;
            --green-rgb: 44, 76, 59;
        }

        body {
            font-family: 'Lato', sans-serif;
            background: linear-gradient(135deg, #ffffff 0%, var(--soft-pink) 50%, var(--mid-pink) 100%);
            background-attachment: fixed;
            color: #3a3a3a;
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5, .font-serif {
            font-family: 'Playfair Display', serif;
            color: var(--dark-green);
        }

        /* ===== Navbar ===== */
        .navbar-saflorist {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--soft-pink);
        }
        .navbar-saflorist .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--dark-green);
            letter-spacing: 1px;
        }
        .navbar-saflorist .nav-link {
            color: var(--dark-green);
            font-weight: 600;
        }
        .navbar-saflorist .nav-link:hover,
        .navbar-saflorist .nav-link.active {
            color: var(--primary-pink);
        }

        /* ===== Kartu (pembayaran, checkout, dll) ===== */
        .card-saflorist {
            background: #ffffff;
            border: 1px solid var(--soft-pink);
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(var(--pink-rgb), 0.12);
        }
        .card-saflorist .card-header {
            background: transparent;
            border-bottom: 1px solid var(--soft-pink);
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            color: var(--dark-green);
        }

        /* ===== Tombol ===== */
        .btn-primary,
        .btn-pay {
            background: linear-gradient(135deg, var(--primary-pink) 0%, var(--primary-pink-dark) 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 24px;
            font-weight: 600;
            letter-spacing: 1px;
            color: #fff;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(var(--pink-rgb), 0.3);
        }
        .btn-primary:hover,
        .btn-pay:hover {
            background: linear-gradient(135deg, var(--primary-pink-dark) 0%, #b55a67 100%);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(var(--pink-rgb), 0.4);
        }
        .btn-outline-saflorist {
            border: 1px solid var(--primary-pink);
            color: var(--primary-pink);
            border-radius: 10px;
            background: #fff;
            font-weight: 600;
        }
        .btn-outline-saflorist:hover {
            background: var(--primary-pink);
            color: #fff;
        }

        /* ===== Form ===== */
        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid var(--border-soft);
            padding: 12px 15px;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-pink);
            box-shadow: 0 0 0 0.25rem rgba(var(--pink-rgb), 0.25);
        }
        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--dark-green);
        }

        /* ===== Utilitas warna ===== */
        .text-pink { color: var(--primary-pink) !important; }
        .text-green { color: var(--dark-green) !important; }
        .bg-soft-pink { background: var(--soft-pink) !important; }
        .badge-pink { background: var(--soft-pink); color: var(--primary-pink-dark); }
        .badge-green { background: rgba(var(--green-rgb), 0.1); color: var(--dark-green); }
        a { color: var(--primary-pink); }
        a:hover { color: var(--primary-pink-dark); }

        /* ===== Footer ===== */
        .footer-saflorist {
            color: var(--text-gray);
            font-size: 0.85rem;
        }
    </style>

    @stack('styles')
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-saflorist sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fa-solid fa-spa text-pink me-1"></i> SAFLORIST
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Pesanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Profil</a></li>
                </ul>
    <title>@yield('title', 'Saflorist')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-pink: #D36B7A;
            --light-pink: #FDF5F6;
            --dark-green: #2C4C3B;
            --text-gray: #6c757d;
        }
        body {
            font-family: 'Lato', sans-serif;
            background: linear-gradient(135deg, #ffffff 0%, #FCE8EB 50%, #F5C8D0 100%);
            background-attachment: fixed;
            min-height: 100vh;
        }
        h1, h2, h3, h4, h5, .brand { font-family: 'Playfair Display', serif; color: var(--dark-green); font-weight: 600; }
        .navbar-saf { background: #fff; box-shadow: 0 2px 12px rgba(0,0,0,.05); }
        .brand-img { height: 40px; mix-blend-mode: multiply; }
        .card-saf { background: #fff; border: 0; border-radius: 16px; box-shadow: 0 6px 24px rgba(211,107,122,.15); padding: 1.75rem; }
        .form-label { font-weight: 600; font-size: .85rem; color: var(--dark-green); }
        .form-control, .form-select { border-radius: 10px; padding: 12px 15px; border: 1px solid #e0e0e0; }
        .form-control:focus, .form-select:focus { border-color: var(--primary-pink); box-shadow: 0 0 0 .25rem rgba(211,107,122,.25); }
        .form-check-input:checked { background-color: var(--primary-pink); border-color: var(--primary-pink); }
        .btn-saf { background: linear-gradient(135deg, var(--primary-pink) 0%, #c25a69 100%); color: #fff; border: 0; border-radius: 10px; padding: 12px 24px; font-weight: 600; letter-spacing: 1px; box-shadow: 0 4px 15px rgba(211,107,122,.3); transition: all .3s; }
        .btn-saf:hover { background: linear-gradient(135deg, #c25a69 0%, #b55a67 100%); color: #fff; transform: translateY(-2px); }
        .btn-outline-saf { border: 1px solid var(--primary-pink); color: var(--primary-pink); border-radius: 10px; background: #fff; }
        .btn-outline-saf:hover { background: var(--primary-pink); color: #fff; }
        .text-muted-saf { color: var(--text-gray); }
        a { color: var(--primary-pink); }
    </style>
</head>
<body>
    <nav class="d-flex flex-wrap gap-2">
  <a href="{{ url('/paket') }}"   class="nav-btn {{ request()->is('paket*') ? 'active' : '' }}">Paket</a>
  <a href="{{ url('/catalog') }}" class="nav-btn {{ request()->is('catalog*') ? 'active' : '' }}">Katalog</a>
  <a href="{{ route('custom.create') }}" class="nav-btn {{ request()->routeIs('custom.*') ? 'active' : '' }}">Buat Custom</a>
  <a href="{{ url('/orders') }}"  class="nav-btn {{ request()->is('orders*') ? 'active' : '' }}">Riwayat Pesanan</a>
  <a href="{{ url('/profile') }}" class="nav-btn {{ request()->is('profile*') ? 'active' : '' }}">Profil</a>

  <form method="POST" action="{{ route('logout') }}" class="d-inline">
    @csrf
    <button type="submit" class="nav-btn">Keluar</button>
  </form>
</nav>

    <main class="container py-5">
        @yield('content')
    </main>

    <footer class="text-center py-4 footer-saflorist">
        &copy; {{ date('Y') }} Saflorist Kediri. Handcrafted with love.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    <main class="container pb-5">
        @yield('content')
    </main>
</body>
</html>