<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Inicio') - VetSystem</title>
    <link rel="stylesheet" href="{{ asset('css/branding.css') }}">
</head>
<body>
    @include('partials.encabezado')
    @include('partials.menu')

    <main class="contenido">
        @if (session('success'))
            <div class="alerta-exito">{{ session('success') }}</div>
        @endif

        @yield('contenido')
    </main>

    @include('partials.pie')
</body>
</html>
