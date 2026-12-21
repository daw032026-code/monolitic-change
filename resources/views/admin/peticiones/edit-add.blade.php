@extends('layouts.admin')

@section('content')
    @php($editando = isset($peticion))
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">{{ $editando ? 'Editar petición' : 'Nueva petición' }}</h2>
        <a href="{{ route('admin.peticiones.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
    </div>

    <form method="POST" enctype="multipart/form-data" class="card card-body"
        action="{{ $editando ? route('admin.peticiones.update', $peticion->id) : route('admin.peticiones.store') }}">
        @csrf
        @if ($editando)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" class="form-control @error('titulo') is-invalid @enderror" id="titulo" name="titulo"
                value="{{ old('titulo', $editando ? $peticion->titulo : '') }}" required>
            @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion" rows="6"
                required>{{ old('descripcion', $editando ? $peticion->descripcion : '') }}</textarea>
            @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="destinatario" class="form-label">Destinatario</label>
                <input type="text" class="form-control @error('destinatario') is-invalid @enderror" id="destinatario" name="destinatario"
                    value="{{ old('destinatario', $editando ? $peticion->destinatario : '') }}" required>
                @error('destinatario') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="categoria" class="form-label">Categoría</label>
                <select class="form-select @error('categoria') is-invalid @enderror" id="categoria" name="categoria" required>
                    <option value="">Elige una categoría</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected(old('categoria', $editando ? $peticion->categoria_id : '') == $categoria->id)>{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
                @error('categoria') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        @if ($editando && $peticion->files->count())
            <p class="mb-2">Imágenes actuales:</p>
            <div class="d-flex flex-wrap gap-2 mb-3">
                @foreach ($peticion->files as $file)
                    <img src="{{ asset($file->file_path) }}" alt="{{ $file->name }}" class="rounded object-fit-cover" style="width: 120px; height: 80px;">
                @endforeach
            </div>
        @endif

        <div class="mb-4">
            <label for="file" class="form-label">{{ $editando ? 'Cambiar imágenes (sustituyen a las actuales)' : 'Imágenes' }}</label>
            <input type="file" class="form-control @error('file') is-invalid @enderror @error('file.*') is-invalid @enderror" id="file" name="file[]" accept="image/*" multiple>
            @error('file') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @error('file.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div>
            <button type="submit" class="btn btn-success">{{ $editando ? 'Guardar cambios' : 'Crear petición' }}</button>
        </div>
    </form>
@endsection
