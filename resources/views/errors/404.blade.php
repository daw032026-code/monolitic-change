@extends('layouts.public')

@section('title', 'Página no encontrada · Change.org')

@section('content')
  <main class="container text-center py-5">
    <p class="display-1 fw-bold text-danger mb-0">404</p>
    <h1 class="fw-bold">Esta página no existe</h1>
    <p class="text-body-secondary mb-4">Puede que la dirección esté mal escrita o que la página se haya borrado.</p>
    <a href="{{ route('home') }}" class="btn btn-warning">Volver al inicio</a>
    <a href="{{ route('peticiones.index') }}" class="btn btn-outline-light ms-2">Ver peticiones</a>
  </main>
@endsection
