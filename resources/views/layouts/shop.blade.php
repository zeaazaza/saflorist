<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#5B2A3C">
  <title>@yield('title') · {{ config('florist.name') }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/orders.css') }}" rel="stylesheet">
  <link href="{{ asset('css/bg.css') }}" rel="stylesheet">
</head>
<body class="sp-body bg-bunga">
<header class="sp-bar">
  <a href="@yield('back', url('/'))" class="sp-back" aria-label="Kembali"><i class="bi bi-arrow-left"></i></a>
  <span class="sp-bar-title">@yield('title')</span>
  <a class="sp-bar-brand" href="{{ app(\App\Services\OrderService::class)->csLink() }}" target="_blank" rel="noopener" aria-label="Chat CS lewat WhatsApp"><i class="bi bi-headset"></i></a>
</header>
<main class="sp-wrap sp-wide">@yield('content')</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/orders.js') }}"></script>
</body>
</html>