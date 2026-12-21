@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">{{ $peticion->titulo }}</h2>
        <a href="{{ route('admin.peticiones.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="row g-2">
                @forelse ($peticion->files as $file)
                    <div class="col-6">
                        <img src="{{ asset($file->file_path) }}" class="img-fluid rounded" alt="{{ $file->name }}">
                    </div>
                @empty
                    <div class="col-12">
                        <img src="{{ asset('imagenes/detalle.jpg') }}" class="img-fluid rounded" alt="Sin imagen">
                    </div>
                @endforelse
            </div>
            <h5 class="mt-4">Descripción</h5>
            <p style="white-space: pre-line">{{ $peticion->descripcion }}</p>
        </div>

        <div class="col-lg-5">
            <ul class="list-group mb-3">
                <li class="list-group-item"><strong>Estado:</strong> {{ ucfirst($peticion->estado) }}</li>
                <li class="list-group-item"><strong>Destinatario:</strong> {{ $peticion->destinatario }}</li>
                <li class="list-group-item"><strong>Categoría:</strong> {{ $peticion->categoria?->nombre }}</li>
                <li class="list-group-item"><strong>Autor:</strong> {{ $peticion->user?->name }} ({{ $peticion->user?->email }})</li>
                <li class="list-group-item"><strong>Firmantes:</strong> {{ $peticion->firmantes }}</li>
                <li class="list-group-item"><strong>Creada:</strong> {{ $peticion->created_at?->format('d/m/Y H:i') }}</li>
            </ul>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.peticiones.edit', $peticion->id) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Editar</a>
                <form method="POST" action="{{ route('admin.peticiones.estado', $peticion->id) }}">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-success"><i class="bi bi-arrow-repeat"></i> Cambiar estado</button>
                </form>
            </div>
        </div>
    </div>
@endsection
