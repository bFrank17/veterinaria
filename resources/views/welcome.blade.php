@extends('layouts.plantilla')

@section('titulo', 'Bienvenido')

@section('contenido')
    <section class="hero">
        <h1>Bienvenido a Vet<span>System</span></h1>
        <p>Gestiona el historial clínico de tus mascotas, solicita citas y recibe recordatorios de vacunación.</p>

        @guest
            <a href="{{ route('login') }}" class="btn btn-acento">Iniciar sesión</a>
            <a href="{{ route('register') }}" class="btn btn-primario">Crear cuenta</a>
        @endguest

        @auth
            <p>Has iniciado sesión como <strong>{{ Auth::user()->name }}</strong>.</p>
            <a href="{{ route('dashboard') }}" class="btn btn-acento">Ir a mi dashboard</a>
        @endauth
    </section>

    <h2>Nuestros servicios</h2>
    <div class="grid">
        @foreach ($servicios as $servicio)
            <div class="tarjeta">
                <h3>{{ $servicio['titulo'] }}</h3>
                <p>{{ $servicio['descripcion'] }}</p>
            </div>
        @endforeach
    </div>
@endsection
