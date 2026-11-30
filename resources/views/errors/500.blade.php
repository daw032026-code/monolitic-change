@extends('layouts.public')

@section('title', 'Error · Change.org')

@section('content')
  <main class="container text-center py-5">
    <p class="display-1 fw-bold text-danger mb-0">500</p>
    <h1 class="fw-bold">Algo ha fallado</h1>
    <p class="text-body-secondary mb-4">Ha ocurrido un error en el servidor. Inténtalo de nuevo más tarde.</p>
    <a href="{{ route('home') }}" class="btn btn-warning">Volver al inicio</a>
  </main>
@endsection
