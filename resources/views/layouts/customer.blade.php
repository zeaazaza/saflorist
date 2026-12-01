<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    <nav class="navbar navbar-saf mb-4">
        <div class="container">
            <a class="navbar-brand brand fw-bold" href="/">
                <img src="{{ asset('images/logo-saflorist.png') }}" class="brand-img" alt="Saflorist" onerror="this.style.display='none'"> Saflorist
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('custom.create') }}" class="btn btn-outline-saf btn-sm">Pesan Custom</a>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-saf btn-sm">Riwayat Pesanan</a>
                <a href="{{ route('profile.show') }}" class="btn btn-outline-saf btn-sm">Profil</a>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @yield('content')
    </main>
</body>
</html>