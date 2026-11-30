@extends('layouts.public')

@section('content')
  <main>
    <section class="portada text-center py-5">
      <div class="container">
        <h1 class="titulo-portada fw-bold lh-1">El cambio <br>comienza aquí<span class="text-danger">.</span></h1>
        <p class="mb-4">Te ayudaremos a lograr el cambio que quieres ver.</p>
        <form class="col-lg-6 mx-auto position-relative" action="{{ route('peticiones.create') }}" method="GET">
          <p class="fw-bold text-white">Iniciar una petición para...</p>
          <textarea class="form-control mb-3 rounded-3" name="titulo" rows="4"
            placeholder="Es muy difícil moverse en silla de ruedas por Toledo"></textarea>
          <button type="submit"
            class="btn btn-warning rounded-circle position-absolute bottom-0 end-0 m-3 boton-flecha"><i
              class="bi bi-arrow-right"></i></button>
        </form>
        <a href="{{ route('peticiones.create') }}" class="text-white">Ya tengo el borrador de mi petición <i
            class="bi bi-arrow-right"></i></a>

        <h2 class="h4 fw-bold mt-5 mb-4">Conoce a personas reales que están transformando sus comunidades.</h2>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3 justify-content-center">
          <div class="col">
            <img src="{{ asset('imagenes/story1.jpg') }}" class="foto-historia rounded-circle" alt="Historia de impacto">
            <div class="etiqueta-firmas bg-body-secondary border rounded-pill position-relative mx-auto py-1">
              <span class="fw-bold"><i class="bi bi-circle-fill text-danger small"></i> Trending!</span><br>204.521
              firmas
            </div>
          </div>
          <div class="col">
            <img src="{{ asset('imagenes/story2.jpg') }}" class="foto-historia rounded-circle" alt="Historia de impacto">
            <div class="etiqueta-firmas bg-body-secondary border rounded-pill position-relative mx-auto py-1">
              <span class="fw-bold"><i class="bi bi-circle-fill text-danger small"></i> Victory!</span><br>157.904
              firmas
            </div>
          </div>
          <div class="col">
            <img src="{{ asset('imagenes/story3.jpg') }}" class="foto-historia rounded-circle" alt="Historia de impacto">
            <div class="etiqueta-firmas bg-body-secondary border rounded-pill position-relative mx-auto py-1">
              <span class="fw-bold"><i class="bi bi-circle-fill text-danger small"></i> Victory!</span><br>96.224 firmas
            </div>
          </div>
          <div class="col">
            <img src="{{ asset('imagenes/story4.jpg') }}" class="foto-historia rounded-circle" alt="Historia de impacto">
            <div class="etiqueta-firmas bg-body-secondary border rounded-pill position-relative mx-auto py-1">
              <span class="fw-bold"><i class="bi bi-circle-fill text-danger small"></i> Trending!</span><br>67.341
              firmas
            </div>
          </div>
          <div class="col">
            <img src="{{ asset('imagenes/story5.jpg') }}" class="foto-historia rounded-circle" alt="Historia de impacto">
            <div class="etiqueta-firmas bg-body-secondary border rounded-pill position-relative mx-auto py-1">
              <span class="fw-bold"><i class="bi bi-circle-fill text-danger small"></i> Trending!</span><br>100.824
              firmas
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="container text-center py-4">
      <h2 class="h4 fw-bold mb-4">Usar la plataforma de peticiones n.º 1 es fácil</h2>
      <div class="row row-cols-1 row-cols-md-3 g-4">
        <div class="col">
          <span class="badge rounded-pill text-bg-primary fs-5 mb-2">1</span>
          <p class="fw-bold">Crea una petición en dos minutos</p>
        </div>
        <div class="col">
          <span class="badge rounded-pill text-bg-primary fs-5 mb-2">2</span>
          <p class="fw-bold">Consigue apoyo gracias a nuestra comunidad</p>
        </div>
        <div class="col">
          <span class="badge rounded-pill text-bg-primary fs-5 mb-2">3</span>
          <p class="fw-bold">Llega hasta los responsables</p>
        </div>
      </div>
    </section>

    <section class="container py-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold mb-0">Apoya causas que te importan</h2>
        <a href="{{ route('peticiones.index') }}" class="btn btn-outline-light">Ver todas</a>
      </div>
      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
        @forelse ($peticiones as $peticion)
          <div class="col">
            <div class="card h-100">
              @php($imagen = $peticion->files->first())
              <img src="{{ $imagen ? asset($imagen->file_path) : asset('imagenes/home_p' . ($loop->index % 4 + 1) . '.jpg') }}" class="card-img-top img-tarjeta" alt="">
              <div class="card-body">
                <div class="raya-roja mb-2"></div>
                <h3 class="h6 fw-bold">{{ $peticion->titulo }}</h3>
                <p class="small text-body-secondary">{{ number_format($peticion->firmantes, 0, ',', '.') }} firmas</p>
                <a href="{{ route('peticiones.show', $peticion->id) }}" class="btn btn-outline-light btn-sm">Ver petición</a>
              </div>
            </div>
          </div>
        @empty
          <p class="text-body-secondary">Todavía no hay peticiones aceptadas.</p>
        @endforelse
      </div>
    </section>

    <section class="container py-4">
      <div class="row align-items-center bg-body-secondary rounded-4 p-4 mx-0">
        <div class="col-md-6">
          <h2 class="fw-bold">Impulsado por personas, no beneficios</h2>
          <p>Independiente y financiada por sus miembros, sin anuncios ni accionistas.</p>
          <a href="#" class="btn btn-outline-light">Contribuir</a>
        </div>
        <div class="col-md-6 text-center">
          <img src="{{ asset('imagenes/powered.png') }}" class="img-fluid w-75"
            alt="Ilustración de tres personas con la bandera de Change.org">
        </div>
      </div>
    </section>
  </main>
@endsection
