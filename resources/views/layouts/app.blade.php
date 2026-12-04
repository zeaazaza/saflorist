<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#E3EDE6">
  <title>@yield('title', 'Saflorist')</title>

  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500&family=Nunito+Sans:wght@400;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/saflorist.css') }}" rel="stylesheet">
  <link href="{{ asset('css/navbar.css') }}" rel="stylesheet">
  @stack('styles')
</head>
<body>

  @include('partials.navbar')

  @yield('content')

  <footer class="site-footer mt-5 py-4">
    <div class="container d-flex flex-wrap justify-content-between gap-2 small">
      <span class="serif text-white">Saflorist</span>
      <span>&copy; {{ date('Y') }} Saflorist. Seluruh hak dilindungi.</span>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/saflorist.js') }}"></script>
  @stack('scripts')
</body>
</html>