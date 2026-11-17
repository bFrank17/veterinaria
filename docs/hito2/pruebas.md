# Casos de prueba manuales – Hito 2

Usuario de prueba: `propietario@vetsystem.test` / `password` (después de `php artisan migrate:fresh --seed`).

| N.º | Caso de prueba | Pasos | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| 1 | Registrar mascota con campos vacíos | Mis mascotas → Registrar mascota → dejar todo vacío → Guardar | Se muestran los errores: nombre, especie, sexo y fecha de nacimiento son obligatorios | Se muestran los mensajes de error en español para nombre, especie, sexo y fecha de nacimiento (Figura 13) | Aprobado |
| 2 | Registrar mascota correctamente | Llenar nombre "Rocky", especie Perro, sexo Macho, fecha válida → Guardar | Mensaje "Mascota "Rocky" registrada correctamente" y aparece en el listado y en la tabla `mascotas` | Mensaje de éxito y la mascota aparece en el listado (Figuras 11 y 12) | Aprobado |
| 3 | Fecha de nacimiento futura | Registrar mascota con fecha de mañana | Error: la fecha de nacimiento debe ser anterior o igual a hoy | | |
| 4 | Solicitar cita correctamente | Mis citas → Solicitar cita → elegir mascota, veterinario, fecha futura, hora y motivo → Solicitar | Mensaje de éxito y la cita aparece como "Pendiente" en Mis citas y en la tabla `citas` | Mensaje de éxito y la cita aparece como Pendiente en Mis citas (Figura 15) | Aprobado |
| 5 | Horario ocupado | Solicitar otra cita con el mismo veterinario, fecha y hora de la prueba 4 | Error: "El veterinario ya tiene una cita en ese horario" | Se muestra el error de horario ocupado y no se registra la cita (Figura 14) | Aprobado |
| 6 | Cancelar cita | En Mis citas, clic en "Cancelar" de una cita pendiente | Mensaje de éxito y el estado cambia a "Cancelada" | El estado de la cita cambia a Cancelada (Figura 6) | Aprobado |
| 7 | Acceso a mascota de otro propietario | Con propietario@vetsystem.test abrir `/propietario/mascotas/{id}` de la mascota "Luna" (de María Torres) | Error 403 "Esta mascota no te pertenece" | | |
| 8 | Acceso de otro tipo de usuario | Con veterinario@vetsystem.test abrir `/propietario/mascotas` | Error 403 | | |
