@extends('layouts.plantilla')

@section('titulo', 'Acceso denegado')

@section('contenido')
    <div class="tarjeta">
        <h1>403 - Acceso denegado</h1>
        <p>{{ $exception->getMessage() ?: 'No tienes permiso para acceder a esta sección.' }}</p>
        <a href="{{ route('dashboard') }}" class="btn btn-primario">Volver a mi dashboard</a>
    </div>
@endsection
