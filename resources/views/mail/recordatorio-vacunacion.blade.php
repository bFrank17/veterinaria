<!DOCTYPE html>
<html lang="es">
<body style="font-family: Arial, sans-serif; color: #1F2937;">
    <h2 style="color: #0F766E;">VetSystem</h2>
    <p>Hola, {{ $vacunacion->mascota->propietario->name }}:</p>
    <p>
        Te recordamos que <strong>{{ $vacunacion->mascota->nombre }}</strong> tiene programada su próxima
        {{ strtolower($vacunacion->nombreTipo()) }} (<strong>{{ $vacunacion->producto }}</strong>)
        para el <strong>{{ $vacunacion->proxima_dosis->format('d/m/Y') }}</strong>.
    </p>
    <p>Puedes solicitar una cita desde tu cuenta en VetSystem.</p>
    <p style="color: #6B7280; font-size: 12px;">Este es un mensaje automático, no respondas a este correo.</p>
</body>
</html>
