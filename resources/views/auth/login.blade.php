<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Saflorist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/splash.css') }}">

    <style>
        :root {
            --primary-pink: #D36B7A;
            --light-pink: #FDF5F6;
            --dark-green: #2C4C3B;
            --text-gray: #6c757d;
            --seam: 240px; /* lebar area transisi foto -> form (boleh 160px - 300px) */
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: #FEF6F7;
            height: 100vh;
            height: 100dvh;
            margin: 0;
            overflow: hidden;
        }

        /* --- LAYOUT KIRI (GAMBAR) --- */
        .login-left {
            position: relative;
            height: 100vh;
            height: 100dvh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 4rem;
            color: white;
            z-index: 11;            /* di atas panel form supaya fade menimpa form */
            pointer-events: none;   /* area overlap tidak menghalangi klik */
        }

        /* Foto dipindah ke ::before supaya hanya foto yang memudar, teks tetap tajam */
        .login-left::before {
            content: '';
            position: absolute;
            inset: 0 calc(var(--seam) * -0.6) 0 0;
            z-index: 0;
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)),
                        url('{{ asset('images/bg-login.jpg') }}') center / cover no-repeat;
            -webkit-mask-image: linear-gradient(to right,
                #000 0%, #000 30%,
                rgba(0,0,0,.94) 38%, rgba(0,0,0,.84) 46%,
                rgba(0,0,0,.70) 54%, rgba(0,0,0,.54) 62%,
                rgba(0,0,0,.38) 70%, rgba(0,0,0,.24) 78%,
                rgba(0,0,0,.12) 86%, rgba(0,0,0,.04) 94%,
                transparent 100%);
                    mask-image: linear-gradient(to right,
                #000 0%, #000 30%,
                rgba(0,0,0,.94) 38%, rgba(0,0,0,.84) 46%,
                rgba(0,0,0,.70) 54%, rgba(0,0,0,.54) 62%,
                rgba(0,0,0,.38) 70%, rgba(0,0,0,.24) 78%,
                rgba(0,0,0,.12) 86%, rgba(0,0,0,.04) 94%,
                transparent 100%);
        }

        /* Cahaya pink lembut di titik pertemuan */
        .login-left::after {
            content: '';
            position: absolute;
            inset: 0 calc(var(--seam) * -0.6) 0 0;
            z-index: 1;
            background: linear-gradient(to right,
                rgba(245, 200, 208, 0) 25%,
                rgba(245, 200, 208, 0.10) 45%,
                rgba(245, 200, 208, 0.16) 62%,
                rgba(245, 200, 208, 0.08) 82%,
                rgba(245, 200, 208, 0) 100%);
        }

        .login-left > div:first-child {
            position: relative;
            z-index: 2;
            pointer-events: auto;
        }

        .login-left h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .login-left p {
            font-size: 1.1rem;
            font-weight: 300;
            max-width: 400px;
            line-height: 1.6;
        }

        .feature-badges {
            position: absolute;
            bottom: 40px;
            display: flex;
            gap: 20px;
            z-index: 2;
        }

        .feature-badge {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
            font-weight: 700;
        }

        .feature-badge i {
            font-size: 1.5rem;
            color: var(--primary-pink);
        }

        /* --- LAYOUT KANAN (FORM) --- */
        .login-right {
            background: linear-gradient(135deg, #ffffff 0%, #FCE8EB 50%, #F5C8D0 100%);
            height: 100vh;
            height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem;
            position: relative;
            z-index: 1;
            overflow-x: hidden;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(211,107,122,.35) transparent;
        }

        /* Desktop: panel form melebar ke kiri, masuk ke bawah foto */
        @media (min-width: 769px) {
            .login-right {
                margin-left: calc(var(--seam) * -1);
                flex: 0 0 auto;
                width: calc(50% + var(--seam));
                padding-left: calc(var(--seam) + 2rem);
                -webkit-mask-image: linear-gradient(to right, transparent 0, rgba(0,0,0,.08) calc(var(--seam) * .2), rgba(0,0,0,.3) calc(var(--seam) * .45), rgba(0,0,0,.65) calc(var(--seam) * .72), rgba(0,0,0,.92) calc(var(--seam) * .9), #000 var(--seam));
                        mask-image: linear-gradient(to right, transparent 0, rgba(0,0,0,.08) calc(var(--seam) * .2), rgba(0,0,0,.3) calc(var(--seam) * .45), rgba(0,0,0,.65) calc(var(--seam) * .72), rgba(0,0,0,.92) calc(var(--seam) * .9), #000 var(--seam));
            }
        }

        .login-right::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 450px;
            height: 450px;
            background: rgba(211, 107, 122, 0.25);
            border-radius: 50%;
            filter: blur(90px);
            z-index: -1;
        }

        .login-right::after {
            content: '';
            position: absolute;
            bottom: -100px;
            left: -100px;
            width: 400px;
            height: 400px;
            background: rgba(44, 76, 59, 0.1);
            border-radius: 50%;
            filter: blur(80px);
            z-index: -1;
        }

        .login-form-container {
            width: 100%;
            max-width: 400px;
            margin: auto;
            position: relative;
            z-index: 2;
        }

        .brand-logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brand-logo img {
            width: 100%;
            max-width: 150px;
            aspect-ratio: 1 / 1.14;
            object-fit: cover;
            object-position: center;
            display: block;
            margin: 0 auto 14px;
            background: #ffffff;
            /* bentuk lengkung (arch) ala butik bunga */
            border-radius: 999px 999px 26px 26px;
            border: 5px solid rgba(255, 255, 255, 0.85);
            box-shadow: 0 14px 32px rgba(211, 107, 122, 0.22),
                        0 3px 8px rgba(211, 107, 122, 0.12);
            /* garis tipis pink di luar bingkai */
            outline: 1px solid rgba(211, 107, 122, 0.45);
            outline-offset: 7px;
        }

        .welcome-text {
            text-align: center;
            margin-bottom: 2rem;
        }

        .welcome-text h3 {
            font-family: 'Playfair Display', serif;
            color: var(--dark-green);
            font-weight: 600;
        }

        .welcome-text p {
            color: var(--text-gray);
            font-size: 0.9rem;
        }

        /* --- STYLING INPUT & TOMBOL --- */
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            background-color: #ffffff;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary-pink);
            box-shadow: 0 0 0 0.25rem rgba(211, 107, 122, 0.25);
        }

        .input-group-text {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-right: none;
            border-radius: 10px 0 0 10px;
            color: var(--text-gray);
        }

        /* --- STYLING IKON MATA PASSWORD --- */
        .toggle-password {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-left: none;
            border-radius: 0 10px 10px 0;
            color: var(--text-gray);
            cursor: pointer;
            transition: all 0.3s;
        }

        .toggle-password:hover {
            color: var(--primary-pink);
        }

        /* Memastikan input password tidak tertutup ikon mata */
        .password-input {
            padding-right: 45px !important;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--dark-green);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-pink) 0%, #c25a69 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(211, 107, 122, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #c25a69 0%, #b55a67 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(211, 107, 122, 0.4);
        }

        .btn-outline-google {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            color: var(--text-gray);
            background: #ffffff;
            transition: all 0.3s;
        }

        .btn-outline-google:hover {
            background-color: #f1f1f1;
            border-color: #ccc;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: var(--text-gray);
            font-size: 0.8rem;
            margin: 1.5rem 0;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e0e0e0;
        }

        .divider::before { margin-right: 10px; }
        .divider::after { margin-left: 10px; }


        /* --- RESPONSIVE TINGGI LAYAR (desktop/laptop zoom 100%) --- */
        @media (min-width: 769px) and (max-height: 860px) {
            .login-right { padding-top: 1.25rem; padding-bottom: 1.25rem; }
            .brand-logo { margin-bottom: 1rem; }
            .brand-logo img { max-width: 110px; margin-bottom: 10px; outline-offset: 5px; border-width: 4px; }
            .welcome-text { margin-bottom: 1.1rem; }
            .welcome-text h3 { font-size: 1.5rem; margin-bottom: .2rem; }
            .welcome-text p { font-size: .85rem; margin-bottom: 0; }
            .login-form-container .form-control { padding-top: 9px; padding-bottom: 9px; }
            .login-form-container .mb-3 { margin-bottom: .75rem !important; }
            .login-form-container .mb-4 { margin-bottom: 1rem !important; }
            .btn-primary, .btn-outline-google { padding: 10px; }
            .divider { margin: 1rem 0; }
        }
        @media (min-width: 769px) and (max-height: 700px) {
            .brand-logo img { max-width: 84px; margin-bottom: 8px; }
            .brand-logo { margin-bottom: .6rem; }
            .welcome-text p { display: none; }
            .welcome-text { margin-bottom: .8rem; }
            .login-form-container .mb-3 { margin-bottom: .55rem !important; }
            .login-form-container .form-control { padding-top: 7px; padding-bottom: 7px; }
            .btn-primary, .btn-outline-google { padding: 8px; }
            .login-left { padding: 2.5rem; }
            .login-left h1 { font-size: 2.6rem; }
        }
        /* layar lebar tapi sempit (tablet landscape): perkecil judul kiri */
        @media (min-width: 769px) and (max-width: 1100px) {
            .login-left { padding: 2.5rem; }
            .login-left h1 { font-size: 2.6rem; }
            .feature-badges { gap: 12px; flex-wrap: wrap; }
        }

        /* --- RESPONSIVE MOBILE --- */
        @media (max-width: 768px) {
            body { overflow: auto; background-color: white; }
            .login-left { display: none; }
            .login-right {
                border-radius: 0;
                height: auto;
                min-height: 100vh;
                padding: 2rem 1.5rem;
                box-shadow: none;
                background: linear-gradient(135deg, #ffffff 0%, #FCE8EB 50%, #F5C8D0 100%);
            }
            .brand-logo img {
                max-width: 130px;
            }
        }
    </style>
</head>
<body>

    <!-- ======================= SPLASH SCREEN (hanya satu) ======================= -->
    <div id="splash-screen">
        <div class="splash-glow"></div>
        <div id="corner-decor"></div>
        <div id="bloom-rings"></div>
        <div id="petals-container"></div>

        <div class="splash-content">
            <img src="{{ asset('images/logo-saflorist-lama.png') }}" alt="Saflorist Logo" class="splash-logo">
            <div class="splash-loader"><span></span></div>
        </div>
    </div>
    <!-- ========================================================================== -->

    <div class="container-fluid p-0">
        <div class="row g-0">

            <div class="col-md-6 d-none d-md-flex login-left">
                <div>
                    <h1>Say It Better<br>With Flowers</h1>
                    <p>Beautiful blooms for every occasion. Handcrafted with love, delivered with care dari Saflorist Kediri.</p>
                </div>

                <div class="feature-badges">
                    <div class="feature-badge">
                        <i class="fa-solid fa-truck-fast"></i>
                        <span>Fast & Reliable<br>Delivery</span>
                    </div>
                    <div class="feature-badge">
                        <i class="fa-solid fa-leaf"></i>
                        <span>Fresh Flowers<br>Always</span>
                    </div>
                    <div class="feature-badge">
                        <i class="fa-regular fa-heart"></i>
                        <span>Happiness<br>Guaranteed</span>
                    </div>
                </div>
            </div>

            <div class="col-md-6 login-right">
                <div class="login-form-container">

                    <div class="brand-logo">
                        <img src="{{ asset('images/logo-saflorist-lama.png') }}" alt="Saflorist Logo">
                    </div>

                    <div class="welcome-text">
                        <h3>Selamat Datang!</h3>
                        <p>Silakan masuk untuk melanjutkan pesanan Anda.</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Masukkan email Anda">
                            </div>
                            @error('email')
                                <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" class="form-control password-input @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
                                <span class="input-group-text toggle-password" id="togglePassword">
                                    <i class="fa-regular fa-eye-slash" id="eyeIcon"></i>
                                </span>
                            </div>
                            @error('password')
                                <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small" for="remember">Ingat Saya</label>
                            </div>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="small text-decoration-none" style="color: var(--primary-pink);">Lupa Password?</a>
                            @endif
                        </div>

                       <button type="submit" class="btn btn-primary w-100 mb-4">
                            Masuk <i class="fa-solid fa-arrow-right ms-2"></i>
                        </button>
                                 {{-- ===== TOMBOL TAMU: tempel di login.blade.php, tepat di bawah tombol "Masuk" (sebelum "Belum punya akun?") ===== --}}
<style>
    .gst-wrap { margin: 1rem 0 1.1rem; }
    .gst-or { display: flex; align-items: center; gap: .7rem; color: #9a8f93; font-size: .72rem; letter-spacing: .18em; font-weight: 700; margin-bottom: .8rem; }
    .gst-or::before, .gst-or::after { content: ""; flex: 1; height: 1px; background: rgba(0,0,0,.1); }
    .gst-btn {
        display: flex; align-items: center; justify-content: center; gap: .55rem; width: 100%;
        padding: .7rem 1rem; border-radius: 12px; font-weight: 700; font-size: .92rem; text-decoration: none;
        color: #3d5d4b; background: linear-gradient(120deg, #e4efe8, #cfe0d5);
        border: 1px solid rgba(61,93,75,.22); box-shadow: 0 4px 12px rgba(61,93,75,.12);
        transition: transform .2s, box-shadow .2s, background .2s, color .2s;
    }
    .gst-btn:hover { color: #a2405f; background: #fff; transform: translateY(-1px); box-shadow: 0 8px 18px rgba(162,64,95,.18); }
    .gst-btn i { font-size: 1.05rem; }
    .gst-note { margin: .55rem 0 0; text-align: center; font-size: .76rem; color: #8a8078; }
    .gst-alert { margin-bottom: .8rem; padding: .6rem .9rem; border-radius: 12px; font-size: .84rem; color: #7a5a1f; background: #fff3d6; border: 1px solid rgba(190,140,40,.3); }
</style>

<div class="gst-wrap">
    @if (session('url.intended'))
        <div class="gst-alert"><i class="bi bi-info-circle me-1"></i>Masuk dulu untuk melanjutkan pemesananmu.</div>
    @endif
    <div class="gst-or">ATAU</div>
    <a href="{{ route('shop.catalog') }}" class="gst-btn">
        <i class="bi bi-eye"></i> Lihat Katalog sebagai Tamu
    </a>
    <p class="gst-note">Tamu bisa melihat produk. Untuk memesan, kamu perlu masuk dulu.</p>
</div>

                        <div class="text-center">
                            <span class="small text-muted">Belum punya akun? </span>
                            <a href="{{ route('register') }}" class="small text-decoration-none fw-bold" style="color: var(--primary-pink);">Daftar Sekarang</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SCRIPT UNTUK FITUR LIHAT PASSWORD -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const togglePassword = document.querySelector('#togglePassword');
            const passwordInput = document.querySelector('#password');
            const eyeIcon = document.querySelector('#eyeIcon');

            togglePassword.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                if (type === 'text') {
                    eyeIcon.classList.remove('fa-eye-slash');
                    eyeIcon.classList.add('fa-eye');
                } else {
                    eyeIcon.classList.remove('fa-eye');
                    eyeIcon.classList.add('fa-eye-slash');
                }
            });
        });
    </script>

    <!-- SPLASH SCRIPT: cukup dipanggil SEKALI -->
    <script src="{{ asset('js/splash.js') }}"></script>

</body>
</html>