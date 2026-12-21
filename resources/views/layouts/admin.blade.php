<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel de Administración')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-md bg-white shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/') }}">Volver a Inicio</a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        {{-- Menú lateral --}}
        <nav class="col-md-3 col-lg-2 bg-danger min-vh-100 py-4">
            <div class="d-grid gap-2">
                <a class="btn btn-light" href="{{ route('admin.peticiones.index') }}">
                    <i class="bi bi-megaphone"></i> Peticiones
                </a>
                <a class="btn btn-light" href="{{ route('admin.categorias.index') }}">
                    <i class="bi bi-tags"></i> Categorías
                </a>
                <a class="btn btn-light" href="{{ route('admin.users.index') }}">
                    <i class="bi bi-people"></i> Usuarios
                </a>
            </div>
        </nav>

        {{-- Contenido --}}
        <main class="col-md-9 col-lg-10 px-md-4 py-4">
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
