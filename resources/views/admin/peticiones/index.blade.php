@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Peticiones</h2>
        <a href="{{ route('admin.peticiones.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Agregar petición</a>
    </div>

    @forelse ($peticiones as $peticion)
        <div class="card flex-md-row mb-3 overflow-hidden">
            @php($imagen = $peticion->files->first())
            <img src="{{ $imagen ? asset($imagen->file_path) : asset('imagenes/detalle.jpg') }}" alt="{{ $peticion->titulo }}"
                class="object-fit-cover" style="width: 220px; min-height: 160px;">
            <div class="card-body">
                <div class="d-flex justify-content-between gap-2">
                    <h4 class="card-title h5">{{ $peticion->titulo }}</h4>
                    <span class="badge align-self-start {{ $peticion->estado == 'aceptada' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($peticion->estado) }}</span>
                </div>
                <p class="card-text small text-secondary mb-2">{{ Str::limit($peticion->descripcion, 150) }}</p>
                <p class="card-text small mb-3">
                    <strong>Destinatario:</strong> {{ $peticion->destinatario }} ·
                    <strong>Categoría:</strong> {{ $peticion->categoria?->nombre }} ·
                    <strong>Autor:</strong> {{ $peticion->user?->name }} ·
                    <strong>Firmantes:</strong> {{ $peticion->firmantes }}
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.peticiones.show', $peticion->id) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye"></i> Ver</a>
                    <a href="{{ route('admin.peticiones.edit', $peticion->id) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i> Editar</a>
                    <form method="POST" action="{{ route('admin.peticiones.estado', $peticion->id) }}">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-sm {{ $peticion->estado == 'aceptada' ? 'btn-warning' : 'btn-success' }}">
                            <i class="bi bi-arrow-repeat"></i> {{ $peticion->estado == 'aceptada' ? 'Pasar a pendiente' : 'Aceptar' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.peticiones.delete', $peticion->id) }}" onsubmit="return confirm('¿Seguro que quieres borrar esta petición?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Borrar</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="text-secondary">No hay peticiones.</p>
    @endforelse

    <div class="mt-3">{{ $peticiones->links() }}</div>
@endsection
