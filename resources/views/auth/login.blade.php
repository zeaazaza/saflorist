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
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--light-pink);
            height: 100vh;
            margin: 0;
            overflow: hidden;
        }

        /* --- LAYOUT KIRI (GAMBAR) --- */
        .login-left {
            position: relative;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 4rem;
            color: white;
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)), url('{{ asset('images/bg-login.jpg') }}');
            background-size: cover;
            background-position: center;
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
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            position: relative;
            z-index: 10;
            overflow: hidden;
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            box-shadow: -5px 0 15px rgba(0,0,0,0.05);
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
            position: relative;
            z-index: 2;
        }

        .brand-logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brand-logo img {
            max-width: 160px;
            width: 100%;
            height: auto;
            mix-blend-mode: multiply;
            filter: drop-shadow(0px 4px 6px rgba(0, 0, 0, 0.05));
            margin-bottom: 5px;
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
            padding: 12px 15px 12px 45px;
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
                max-width: 140px;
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
            <img src="{{ asset('images/logo-saflorist.png') }}" alt="Saflorist Logo" class="splash-logo">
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
                        <img src="{{ asset('images/logo-saflorist.png') }}" alt="Saflorist Logo">
                    </div>

                    <div class="welcome-text">
                        <h3>Welcome Back!</h3>
                        <p>Silakan login untuk melanjutkan pesanan Anda.</p>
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

                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            Login <i class="fa-solid fa-arrow-right ms-2"></i>
                        </button>

                        <div class="divider">ATAU</div>

                        <a href="#" class="btn btn-outline-google w-100 mb-4 d-flex justify-content-center align-items-center">
                            <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google" width="20" class="me-2">
                            Lanjutkan dengan Google
                        </a>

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