@extends('layouts.public')

@section('content')
  <main class="container py-5">

    @if (request()->routeIs('peticiones.index'))
      <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">Descubre tu próxima causa</h1>
        <p class="fs-5">Explora millones de peticiones y encuentra las que te interesan</p>
        <form class="row g-2 justify-content-center">
          <div class="col-md-6">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-search"></i></span>
              <input type="search" class="form-control" placeholder="Buscar peticiones" aria-label="Buscar peticiones">
            </div>
          </div>
          <div class="col-md-auto">
            <button class="btn btn-warning w-100 px-4" type="submit">Buscar</button>
          </div>
        </form>
      </div>

      <h2 class="h5 fw-bold">Explorar</h2>
      <div class="row row-cols-3 g-3 mb-5">
        <div class="col">
          <a href="#" class="card bg-body-secondary border-0 text-center text-decoration-none py-4">
            <i class="bi bi-geo-alt fs-2 text-warning"></i>
            <span class="fw-bold small mt-2">Cerca de ti</span>
          </a>
        </div>
        <div class="col">
          <a href="#" class="card bg-body-secondary border-0 text-center text-decoration-none py-4">
            <i class="bi bi-graph-up-arrow fs-2 text-warning"></i>
            <span class="fw-bold small mt-2">Populares</span>
          </a>
        </div>
        <div class="col">
          <a href="#" class="card bg-body-secondary border-0 text-center text-decoration-none py-4">
            <i class="bi bi-flag fs-2 text-warning"></i>
            <span class="fw-bold small mt-2">Victorias</span>
          </a>
        </div>
      </div>

      <h2 class="h5 fw-bold">Temas</h2>
      <div class="d-flex flex-wrap gap-2 mb-5">
        <a href="#" class="btn btn-outline-primary btn-sm text-white">Política y Gobierno</a>
        <a href="#" class="btn btn-outline-primary btn-sm text-white">Políticas Públicas</a>
        <a href="#" class="btn btn-outline-primary btn-sm text-white">Gobierno Local</a>
        <a href="#" class="btn btn-outline-primary btn-sm text-white">Bienestar y Salud</a>
        <a href="#" class="btn btn-outline-primary btn-sm text-white">Medioambiente</a>
        <a href="#" class="btn btn-outline-primary btn-sm text-white">Educación</a>
        <a href="#" class="btn btn-outline-primary btn-sm text-white">Justicia Penal</a>
        <a href="#" class="btn btn-outline-primary btn-sm text-white">Derechos de los Animales</a>
      </div>
    @endif

    <h2 class="{{ request()->routeIs('peticiones.index') ? 'h5' : 'h2' }} fw-bold">{{ $titulo }}</h2>

    @forelse ($peticiones as $peticion)
      <div class="row g-3 py-4 border-bottom">
        <div class="col-8 col-md-10">
          <h3 class="h5 fw-bold"><a href="{{ route('peticiones.show', $peticion->id) }}" class="text-white text-decoration-none">{{ $peticion->titulo }}</a></h3>
          <p class="small text-body-secondary d-none d-md-block">{{ Str::limit($peticion->descripcion, 160) }}</p>
          <p class="small mb-0">
            <span class="fw-bold me-2"><i class="bi bi-pen"></i> {{ number_format($peticion->firmantes, 0, ',', '.') }} firmas</span>
            <span class="text-body-secondary">{{ $peticion->categoria?->nombre }}</span>
            @isset($propias)
              <span class="badge ms-2 {{ $peticion->estado == 'aceptada' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($peticion->estado) }}</span>
            @endisset
          </p>
          @isset($propias)
            <div class="d-flex gap-2 mt-3">
              <a href="{{ route('peticiones.edit', $peticion->id) }}" class="btn btn-outline-light btn-sm"><i class="bi bi-pencil"></i> Editar</a>
              <form method="POST" action="{{ route('peticiones.destroy', $peticion->id) }}" onsubmit="return confirm('¿Seguro que quieres borrar esta petición?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i> Borrar</button>
              </form>
            </div>
          @endisset
        </div>
        <div class="col-4 col-md-2">
          @php($imagen = $peticion->files->first())
          <img src="{{ $imagen ? asset($imagen->file_path) : asset('imagenes/list' . ($loop->index % 6 + 1) . '.jpg') }}" class="img-fluid rounded-3 img-tarjeta w-100" alt="">
        </div>
      </div>
    @empty
      <p class="text-body-secondary py-4">No hay peticiones para mostrar.</p>
    @endforelse

    <div class="mt-4 d-flex justify-content-center">
      {{ $peticiones->links() }}
    </div>

  </main>
@endsection
