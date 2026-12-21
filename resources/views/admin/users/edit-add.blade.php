@extends('layouts.admin')

@section('content')
    @php($editando = isset($user))
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">{{ $editando ? 'Editar usuario' : 'Nuevo usuario' }}</h2>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
    </div>

    <form method="POST" class="card card-body" style="max-width: 600px"
        action="{{ $editando ? route('admin.users.update', $user->id) : route('admin.users.store') }}">
        @csrf
        @if ($editando)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="name" class="form-label">Nombre</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                value="{{ old('name', $editando ? $user->name : '') }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                value="{{ old('email', $editando ? $user->email : '') }}" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">{{ $editando ? 'Nueva contraseña (déjala vacía para no cambiarla)' : 'Contraseña' }}</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password"
                autocomplete="new-password" @unless($editando) required @endunless>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label for="role_id" class="form-label">Rol</label>
            <select class="form-select" id="role_id" name="role_id">
                <option value="1" @selected(old('role_id', $editando ? $user->role_id : 1) == 1)>Usuario</option>
                <option value="2" @selected(old('role_id', $editando ? $user->role_id : 1) == 2)>Admin</option>
            </select>
        </div>

        <div>
            <button type="submit" class="btn btn-success">{{ $editando ? 'Guardar cambios' : 'Crear usuario' }}</button>
        </div>
    </form>
@endsection
