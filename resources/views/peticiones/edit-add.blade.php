@extends('layouts.public')

@section('content')
  @php($editando = isset($peticion))
  <main class="fondo-gris py-4">
    <form method="POST" enctype="multipart/form-data"
      action="{{ $editando ? route('peticiones.update', $peticion->id) : route('peticiones.store') }}">
      @csrf
      @if ($editando)
        @method('PUT')
      @endif

      <div class="container">
        <div class="bg-body rounded-4 overflow-hidden">

          <div class="bg-black px-3 py-5">
            <div class="col-lg-8 mx-auto">
              <div class="raya-roja mb-3"></div>
              <label for="titulo" class="form-label small">Título</label>
              <textarea class="form-control bg-black fs-1 fw-bold @error('titulo') is-invalid @enderror" id="titulo" name="titulo" rows="2"
                placeholder="Tu título único" required>{{ old('titulo', $editando ? $peticion->titulo : request('titulo')) }}</textarea>
              @error('titulo')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="px-3 py-4">
            <div class="col-lg-8 mx-auto">

              <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <button type="button" class="btn btn-outline-secondary btn-sm fw-bold" disabled><i
                    class="bi bi-image"></i> Crear imagen</button>
                <label for="foto" class="btn btn-outline-light btn-sm fw-bold"><i class="bi bi-upload"></i> Usar mi foto</label>
                <input type="file" id="foto" name="file" class="d-none" accept="image/*">
                <span id="nombre-foto" class="small text-body-secondary">
                  {{ $editando && $peticion->files->first() ? 'Foto actual: ' . $peticion->files->first()->name : 'Ninguna foto seleccionada' }}
                </span>
              </div>
              @error('file')
                <div class="text-danger small">{{ $message }}</div>
              @enderror

              <h2 class="fw-bold mt-5">La causa</h2>
              <div class="border rounded-2 overflow-hidden @error('descripcion') border-danger @enderror">
                <div class="bg-primary-subtle border-bottom px-2 py-1">
                  <button type="button" class="btn btn-sm text-white"><i class="bi bi-type-bold"></i></button>
                  <button type="button" class="btn btn-sm text-white"><i class="bi bi-type-italic"></i></button>
                  <button type="button" class="btn btn-sm text-white"><i class="bi bi-list-ol"></i></button>
                  <button type="button" class="btn btn-sm text-white"><i class="bi bi-list-ul"></i></button>
                  <button type="button" class="btn btn-sm text-white"><i class="bi bi-link-45deg"></i></button>
                  <button type="button" class="btn btn-sm text-white"><i class="bi bi-play-btn"></i></button>
                  <button type="button" class="btn btn-sm text-white"><i class="bi bi-card-image"></i></button>
                  <button type="button" class="btn btn-sm text-white"><i class="bi bi-question-circle"></i></button>
                </div>
                <textarea class="form-control border-0 rounded-0" id="causa" name="descripcion" rows="10" aria-label="La causa"
                  required>{{ old('descripcion', $editando ? $peticion->descripcion : '') }}</textarea>
              </div>
              @error('descripcion')
                <div class="text-danger small">{{ $message }}</div>
              @enderror

              <div class="row g-3 mt-4 mb-5">
                <div class="col-md-6">
                  <label for="destinatario" class="form-label fw-bold">¿A quién va dirigida?</label>
                  <input type="text" class="form-control @error('destinatario') is-invalid @enderror" id="destinatario" name="destinatario"
                    value="{{ old('destinatario', $editando ? $peticion->destinatario : '') }}" placeholder="Ayuntamiento de Logroño" required>
                  @error('destinatario')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
                <div class="col-md-6">
                  <label for="categoria" class="form-label fw-bold">Categoría</label>
                  <select class="form-select @error('categoria') is-invalid @enderror" id="categoria" name="categoria" required>
                    <option value="">Elige una categoría</option>
                    @foreach ($categorias as $categoria)
                      <option value="{{ $categoria->id }}" @selected(old('categoria', $editando ? $peticion->categoria_id : '') == $categoria->id)>{{ $categoria->nombre }}</option>
                    @endforeach
                  </select>
                  @error('categoria')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <h2 class="fw-bold mb-3">Por último, ¿cuál es el alcance de tu petición?</h2>
              <div class="row row-cols-1 row-cols-sm-3 g-3 mb-5">
                <div class="col">
                  <input type="radio" class="btn-check" name="alcance" id="local" checked>
                  <label class="btn btn-outline-secondary text-white fw-bold w-100 py-4" for="local">
                    <i class="bi bi-house d-block fs-3 mb-2"></i>Local
                  </label>
                </div>
                <div class="col">
                  <input type="radio" class="btn-check" name="alcance" id="nacional">
                  <label class="btn btn-outline-secondary text-white fw-bold w-100 py-4" for="nacional">
                    <i class="bi bi-bank d-block fs-3 mb-2"></i>Nacional
                  </label>
                </div>
                <div class="col">
                  <input type="radio" class="btn-check" name="alcance" id="global">
                  <label class="btn btn-outline-secondary text-white fw-bold w-100 py-4" for="global">
                    <i class="bi bi-globe-americas d-block fs-3 mb-2"></i>Global
                  </label>
                </div>
              </div>

              @unless ($editando)
                <h2 class="fw-bold">Ya puedes guardar y compartir tu petición</h2>
                <p>Esto es lo que sigue:</p>
                <ol class="list-unstyled">
                  <li class="d-flex align-items-center gap-3 mb-3">
                    <span class="numero border border-2 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px;height: 30px;">1</span>
                    Publica tu petición
                  </li>
                  <li class="d-flex align-items-center gap-3 mb-3">
                    <span class="numero border border-2 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px;height: 30px;">2</span>
                    Completa tu petición (puedes editarla en cualquier momento desde Mis peticiones)
                  </li>
                  <li class="d-flex align-items-center gap-3 mb-3">
                    <span class="numero border border-2 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px;height: 30px;">3</span>
                    Compártela con tus conocidos o con comunidades en línea
                  </li>
                </ol>
                <div class="alert bg-body-secondary border-0 d-flex align-items-center gap-3 p-4 mt-4">
                  <i class="bi bi-graph-up-arrow bg-primary-subtle rounded-circle p-2"></i>
                  <span class="small">Tu petición será visible en Change.org cuando un administrador la acepte.</span>
                </div>
              @endunless
            </div>
          </div>
        </div>
      </div>

      <div class="sticky-bottom bg-body border-top py-3 mt-4">
        <div class="container d-flex justify-content-end gap-2">
          <a href="{{ $editando ? route('peticiones.mine') : route('home') }}" class="btn btn-outline-light btn-lg fw-bold">Volver</a>
          <button type="submit" class="btn btn-warning btn-lg">{{ $editando ? 'Guardar cambios' : 'Publicar petición' }}</button>
        </div>
      </div>
    </form>
  </main>
@endsection

@push('scripts')
  <script>
    // Mostrar el nombre de la foto elegida
    document.getElementById('foto').addEventListener('change', function () {
      document.getElementById('nombre-foto').textContent = this.files.length ? this.files[0].name : 'Ninguna foto seleccionada';
    });
  </script>
@endpush
