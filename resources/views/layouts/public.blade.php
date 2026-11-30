<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Change.org')</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Commissioner:wght@400;700&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body>

  <nav class="navbar navbar-expand-lg sticky-top bg-body border-bottom">
    <div class="container">
      <a class="navbar-brand logo" href="{{ route('home') }}">change.org</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
        aria-label="Abrir menú">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav me-auto">
          @auth
            <li class="nav-item"><a class="nav-link fw-bold text-white" href="{{ route('peticiones.mine') }}">Mis peticiones</a></li>
            <li class="nav-item"><a class="nav-link fw-bold text-white" href="{{ route('peticiones.peticionesfirmadas') }}">Mis firmas</a></li>
          @endauth
          <li class="nav-item"><a class="nav-link fw-bold text-white" href="#">Programa de socios/as</a></li>
          <li class="nav-item"><a class="nav-link fw-bold text-white" href="{{ route('peticiones.index') }}"><i
                class="bi bi-search"></i> Buscar</a></li>
        </ul>
        <a class="btn btn-outline-light" href="{{ route('peticiones.create') }}">Inicia una petición</a>
        @auth
          <span class="nav-link fw-bold text-white ms-4"><i class="bi bi-person-circle"></i> {{ Auth::user()->name }}</span>
          <form method="POST" action="{{ route('logout') }}" class="ms-3">
            @csrf
            <button type="submit" class="btn btn-link nav-link fw-bold text-white">Salir</button>
          </form>
        @else
          <a class="nav-link fw-bold text-white ms-4" href="{{ route('login') }}">Entrar</a>
          <a class="btn btn-warning ms-3" href="{{ route('register') }}">Registrarse</a>
        @endauth
      </div>
    </div>
  </nav>

  {{-- Mensajes flash --}}
  @if (session('error') || session('success'))
    <div class="container mt-3">
      @if (session('error'))
        <div class="alert alert-danger mb-0">{{ session('error') }}</div>
      @endif
      @if (session('success'))
        <div class="alert alert-success mb-0">{{ session('success') }}</div>
      @endif
    </div>
  @endif

  @yield('content')

  <footer class="border-top mt-5 pt-5 pb-4">
    <div class="container">
      <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4">

        <div class="col">
          <h2 class="h6 fw-bold">Participa</h2>
          <ul class="list-unstyled small">
            <li class="mb-2"><a href="{{ route('peticiones.create') }}" class="text-white text-decoration-none">Inicia una petición</a></li>
            <li class="mb-2"><a href="{{ route('peticiones.index') }}" class="text-white text-decoration-none">Busca por tema</a></li>
            <li class="mb-2"><a href="{{ route('peticiones.index') }}" class="text-white text-decoration-none">Busca peticiones</a></li>
          </ul>
        </div>

        <div class="col">
          <h2 class="h6 fw-bold">Aprende</h2>
          <ul class="list-unstyled small">
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Guías para peticiones</a></li>
            <li class="mb-2"><a href="{{ route('peticiones.create') }}" class="text-white text-decoration-none">Crea tu petición</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Reúne firmas</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Contacta a los medios</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Involucra al destinatario de la petición</a></li>
          </ul>
        </div>

        <div class="col">
          <h2 class="h6 fw-bold">Sobre nosotros</h2>
          <ul class="list-unstyled small">
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Sobre Change.org</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Visión</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Equipo</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Empleo</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Prensa</a></li>
          </ul>
        </div>

        <div class="col">
          <h2 class="h6 fw-bold">Ayuda y aspectos legales</h2>
          <ul class="list-unstyled small">
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Centro de ayuda</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Normas de la comunidad</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Política de privacidad</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Términos de uso</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Política de cookies</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Administra cookies</a></li>
          </ul>
        </div>

        <div class="col">
          <h2 class="h6 fw-bold">Síguenos</h2>
          <ul class="list-unstyled small">
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Instagram</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">X</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Facebook</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">TikTok</a></li>
          </ul>
        </div>

      </div>

      <hr class="my-4">

      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 small">
        <div>
          <p class="fw-bold mb-1">© {{ date('Y') }}, Change.org, PBC</p>
          <p class="text-body-secondary mb-0">Esta web está protegida por reCAPTCHA y por Google <a href="#">Política de privacidad</a> y <a href="#">Normas de uso</a>.</p>
        </div>
        <select class="form-select form-select-sm w-auto" aria-label="Idioma">
          <option selected>Español (España)</option>
          <option>English (United States)</option>
          <option>Français</option>
        </select>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>

</html>
