@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Categorías</h2>
        <a href="{{ route('admin.categorias.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Agregar categoría</a>
    </div>

    <table class="table table-hover bg-white align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categorias as $categoria)
                <tr>
                    <td>{{ $categoria->id }}</td>
                    <td>{{ $categoria->nombre }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.categorias.edit', $categoria->id) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i> Editar</a>
                        <form action="{{ route('admin.categorias.delete', $categoria->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que quieres borrar esta categoría?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-secondary">No hay categorías.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $categorias->links() }}
@endsection
