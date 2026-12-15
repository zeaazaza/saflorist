<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Saflorist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
        .register-left {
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
        .register-left::before {
            content: '';
            position: absolute;
            inset: 0 calc(var(--seam) * -0.6) 0 0;
            z-index: 0;
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)),
                        url('{{ asset('images/bg-register.jpg') }}') center / cover no-repeat;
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
        .register-left::after {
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

        .register-left > div:first-child {
            position: relative;
            z-index: 2;
            pointer-events: auto;
        }

        .register-left h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .register-left p {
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
        .register-right {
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
            .register-right {
                margin-left: calc(var(--seam) * -1);
                flex: 0 0 auto;
                width: calc(50% + var(--seam));
                padding-left: calc(var(--seam) + 2rem);
                -webkit-mask-image: linear-gradient(to right, transparent 0, rgba(0,0,0,.08) calc(var(--seam) * .2), rgba(0,0,0,.3) calc(var(--seam) * .45), rgba(0,0,0,.65) calc(var(--seam) * .72), rgba(0,0,0,.92) calc(var(--seam) * .9), #000 var(--seam));
                        mask-image: linear-gradient(to right, transparent 0, rgba(0,0,0,.08) calc(var(--seam) * .2), rgba(0,0,0,.3) calc(var(--seam) * .45), rgba(0,0,0,.65) calc(var(--seam) * .72), rgba(0,0,0,.92) calc(var(--seam) * .9), #000 var(--seam));
            }
        }

        /* EFEK DEKORATIF: Lingkaran Cahaya */
        .register-right::before {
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

        .register-right::after {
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

        .register-form-container {
            width: 100%;
            max-width: 400px;
            margin: auto;
            position: relative;
            z-index: 2;
        }

        /* --- STYLING LOGO --- */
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

        /* --- STYLING FLASH MESSAGE --- */
        .alert-custom {
            border-radius: 10px;
            font-size: 0.9rem;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: none;
        }
        .alert-danger-custom {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }


        /* --- RESPONSIVE TINGGI LAYAR (desktop/laptop zoom 100%) --- */
        @media (min-width: 769px) and (max-height: 860px) {
            .register-right { padding-top: 1.25rem; padding-bottom: 1.25rem; }
            .brand-logo { margin-bottom: 1rem; }
            .brand-logo img { max-width: 110px; margin-bottom: 10px; outline-offset: 5px; border-width: 4px; }
            .welcome-text { margin-bottom: 1.1rem; }
            .welcome-text h3 { font-size: 1.5rem; margin-bottom: .2rem; }
            .welcome-text p { font-size: .85rem; margin-bottom: 0; }
            .register-form-container .form-control { padding-top: 9px; padding-bottom: 9px; }
            .register-form-container .mb-3 { margin-bottom: .75rem !important; }
            .register-form-container .mb-4 { margin-bottom: 1rem !important; }
            .btn-primary, .btn-outline-google { padding: 10px; }
            .divider { margin: 1rem 0; }
        }
        @media (min-width: 769px) and (max-height: 700px) {
            .brand-logo img { max-width: 84px; margin-bottom: 8px; }
            .brand-logo { margin-bottom: .6rem; }
            .welcome-text p { display: none; }
            .welcome-text { margin-bottom: .8rem; }
            .register-form-container .mb-3 { margin-bottom: .55rem !important; }
            .register-form-container .form-control { padding-top: 7px; padding-bottom: 7px; }
            .btn-primary, .btn-outline-google { padding: 8px; }
            .register-left { padding: 2.5rem; }
            .register-left h1 { font-size: 2.6rem; }
        }
        /* layar lebar tapi sempit (tablet landscape): perkecil judul kiri */
        @media (min-width: 769px) and (max-width: 1100px) {
            .register-left { padding: 2.5rem; }
            .register-left h1 { font-size: 2.6rem; }
            .feature-badges { gap: 12px; flex-wrap: wrap; }
        }

        /* --- RESPONSIVE MOBILE --- */
        @media (max-width: 768px) {
            body { overflow: auto; background-color: white; }
            .register-left { display: none; }
            .register-right {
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

    <div class="container-fluid p-0">
        <div class="row g-0">

            <!-- BAGIAN KIRI (GAMBAR) -->
            <div class="col-md-6 d-none d-md-flex register-left">
                <div>
                    <h1>Join Our<br>Floral Journey</h1>
                    <p>Daftarkan diri Anda dan temukan kemudahan dalam memesan buket bunga premium untuk setiap momen berharga Anda.</p>
                </div>

                <div class="feature-badges">
                    <div class="feature-badge">
                        <i class="fa-solid fa-gift"></i>
                        <span>Custom<br>Bouquet</span>
                    </div>
                    <div class="feature-badge">
                        <i class="fa-solid fa-star"></i>
                        <span>Premium<br>Quality</span>
                    </div>
                    <div class="feature-badge">
                        <i class="fa-solid fa-clock"></i>
                        <span>Same Day<br>Delivery</span>
                    </div>
                </div>
            </div>

            <!-- BAGIAN KANAN (FORM REGISTER) -->
            <div class="col-md-6 register-right">
                <div class="register-form-container">

                    <div class="brand-logo">
                        <img src="{{ asset('images/logo-saflorist-lama.png') }}" alt="Saflorist Logo">
                    </div>

                    <div class="welcome-text">
                        <h3>Buat Akun Baru</h3>
                        <p>Lengkapi data di bawah untuk mulai memesan.</p>
                    </div>

                    <!-- FLASH MESSAGE ERROR -->
                    @if($errors->any())
                        <div class="alert alert-danger-custom alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2"></i>
                            <strong>Gagal Mendaftar!</strong>
                            <ul class="mb-0 mt-1 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- FORM REGISTER -->
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="Masukkan nama lengkap">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required placeholder="Masukkan email aktif">
                            </div>
                        </div>

                        <!-- Password Utama -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" class="form-control password-input @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Minimal 8 karakter">
                                <span class="input-group-text toggle-password" id="togglePassword">
                                    <i class="fa-regular fa-eye-slash" id="eyeIcon"></i>
                                </span>
                            </div>
                        </div>

                        <!-- Konfirmasi Password -->
                        <div class="mb-4">
                            <label for="password-confirm" class="form-label">Konfirmasi Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" class="form-control password-input" id="password-confirm" name="password_confirmation" required placeholder="Ulangi password">
                                <span class="input-group-text toggle-password" id="togglePasswordConfirm">
                                    <i class="fa-regular fa-eye-slash" id="eyeIconConfirm"></i>
                                </span>
                            </div>
                        </div>

                        <!-- TOMBOL SUBMIT -->
                        <button type="submit" class="btn btn-primary w-100 mb-4">
                            Daftar Sekarang <i class="fa-solid fa-user-plus ms-2"></i>
                        </button>

                        <div class="text-center">
                            <span class="small text-muted">Sudah punya akun? </span>
                            <a href="{{ route('login') }}" class="small text-decoration-none fw-bold" style="color: var(--primary-pink);">Login di sini</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SCRIPT UNTUK FITUR LIHAT PASSWORD (2 KOLOM) -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // --- 1. Untuk Password Utama ---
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

            // --- 2. Untuk Konfirmasi Password ---
            const togglePasswordConfirm = document.querySelector('#togglePasswordConfirm');
            const passwordConfirmInput = document.querySelector('#password-confirm');
            const eyeIconConfirm = document.querySelector('#eyeIconConfirm');

            togglePasswordConfirm.addEventListener('click', function () {
                const type = passwordConfirmInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordConfirmInput.setAttribute('type', type);

                if (type === 'text') {
                    eyeIconConfirm.classList.remove('fa-eye-slash');
                    eyeIconConfirm.classList.add('fa-eye');
                } else {
                    eyeIconConfirm.classList.remove('fa-eye');
                    eyeIconConfirm.classList.add('fa-eye-slash');
                }
            });

        });
    </script>
</body>
</html>