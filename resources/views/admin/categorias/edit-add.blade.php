@extends('layouts.admin')

@section('content')
    @php($editando = isset($categoria))
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">{{ $editando ? 'Editar categoría' : 'Nueva categoría' }}</h2>
        <a href="{{ route('admin.categorias.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
    </div>

    <form method="POST" class="card card-body" style="max-width: 500px"
        action="{{ $editando ? route('admin.categorias.update', $categoria->id) : route('admin.categorias.store') }}">
        @csrf
        @if ($editando)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre"
                value="{{ old('nombre', $editando ? $categoria->nombre : '') }}" required>
            @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div>
            <button type="submit" class="btn btn-success">{{ $editando ? 'Guardar cambios' : 'Crear categoría' }}</button>
        </div>
    </form>
@endsection
