@extends('layouts.plantilla')

@section('titulo', 'Editar medicamento')

@section('contenido')
    <h1>Editar {{ $medicamento->nombre }}</h1>

    @include('partials.errores')

    <form method="POST" action="{{ route('admin.medicamentos.update', $medicamento) }}" class="tarjeta formulario">
        @csrf
        @method('PUT')

        @include('admin.medicamentos._form')

        <button type="submit" class="btn btn-primario">Guardar cambios</button>
        <a href="{{ route('admin.medicamentos.index') }}" class="btn btn-secundario">Cancelar</a>
    </form>
@endsection
