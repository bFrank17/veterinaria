<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Receta {{ $receta->codigo }} - VetSystem</title>
    <link rel="stylesheet" href="{{ asset('css/branding.css') }}">
</head>
<body class="hoja-receta">
    <div class="receta-acciones">
        <button type="button" class="btn btn-primario" onclick="window.print()">Imprimir o guardar en PDF</button>
        <a href="{{ url()->previous() }}" class="btn btn-secundario">Volver</a>
    </div>

    <div class="receta">
        <div class="receta-encabezado">
            <div>
                <h1>Vet<span>System</span></h1>
                <p>Clínica Veterinaria</p>
            </div>
            <div class="receta-codigo">
                <strong>Receta {{ $receta->codigo }}</strong>
                <p>{{ $receta->created_at->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="detalle">
            <div><span>Paciente</span>{{ $receta->consulta->mascota->nombre }} ({{ $receta->consulta->mascota->especie }})</div>
            <div><span>Propietario</span>{{ $receta->consulta->mascota->propietario->name }}</div>
            <div><span>Peso</span>{{ $receta->consulta->peso }} kg</div>
            <div><span>Diagnóstico</span>{{ $receta->consulta->diagnostico }}</div>
        </div>

        <h2>Indicación</h2>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Medicamento</th>
                    <th>Dosis</th>
                    <th>Frecuencia</th>
                    <th>Duración</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $receta->medicamento->nombreCompleto() }}</td>
                    <td>{{ $receta->dosis }}</td>
                    <td>{{ $receta->frecuencia }}</td>
                    <td>{{ $receta->duracion_dias }} días</td>
                </tr>
            </tbody>
        </table>

        @if ($receta->indicaciones)
            <p><strong>Indicaciones:</strong> {{ $receta->indicaciones }}</p>
        @endif

        <div class="receta-firma">
            <p>______________________________</p>
            <p>{{ $receta->consulta->veterinario->name }}</p>
            <p>Médico veterinario</p>
        </div>
    </div>
</body>
</html>
