@extends('layouts.public')

@section('content')
  <main class="container py-4">
    <div class="row g-4">
      <div class="col-lg-8">
        @php($imagen = $peticion->files->first())
        <img src="{{ $imagen ? asset($imagen->file_path) : asset('imagenes/detalle.jpg') }}" class="img-fluid rounded-4 w-100" alt="{{ $peticion->titulo }}">
        <div class="raya-roja mt-4 mb-3"></div>
        <h1 class="fw-bold">{{ $peticion->titulo }}</h1>
        <p class="text-body-secondary">Creada por {{ $peticion->user?->name }} · {{ $peticion->categoria?->nombre }}</p>

        <h2 class="mt-4">El problema</h2>
        <p style="white-space: pre-line">{{ $peticion->descripcion }}</p>
        <p class="text-body-secondary">Dirigida a: {{ $peticion->destinatario }}</p>
      </div>

      <div class="col-lg-4">
        <div class="card bg-body-secondary">
          <div class="card-body">
            <p class="h2 fw-bold text-center mb-0">{{ number_format($peticion->firmantes, 0, ',', '.') }}</p>
            <p class="text-center small">firmas verificadas</p>
            @php($porcentaje = min(100, $peticion->firmantes))
            <div class="progress mb-4" role="progressbar" aria-label="Progreso de firmas" aria-valuenow="{{ $porcentaje }}" aria-valuemin="0" aria-valuemax="100">
              <div class="progress-bar bg-warning" style="width: {{ $porcentaje }}%"></div>
            </div>
            <h2 class="h5 fw-bold">Firma esta petición</h2>

            @auth
              @if ($peticion->firmas->contains(Auth::id()))
                <p class="small">Ya has firmado esta petición. ¡Gracias!</p>
                <button class="btn btn-secondary w-100" type="button" disabled>Petición firmada</button>
              @else
                <form method="POST" action="{{ route('peticiones.firmar', $peticion->id) }}">
                  @csrf
                  <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" value="{{ Auth::user()->name }}" readonly>
                  </div>
                  <div class="mb-3">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" id="email" value="{{ Auth::user()->email }}" readonly>
                  </div>
                  <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="avisos">
                    <label class="form-check-label small" for="avisos">Quiero saber si esta petición gana</label>
                  </div>
                  <button class="btn btn-warning w-100" type="submit">Firma la petición</button>
                </form>
              @endif
            @else
              <p class="small">Inicia sesión para firmar esta petición.</p>
              <a href="{{ route('login') }}" class="btn btn-warning w-100">Entrar para firmar</a>
            @endauth
          </div>
        </div>
      </div>
    </div>
  </main>
@endsection
