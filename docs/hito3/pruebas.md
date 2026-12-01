# Casos de prueba manuales – Hito 3

Datos iniciales: `php artisan migrate:fresh --seed`. Contraseña de todos los usuarios de prueba: `password`.

| N.º | Caso de prueba | Pasos | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| 1 | Veterinario confirma una cita | veterinario@vetsystem.test → Agenda → Hoy → Confirmar en la cita pendiente de Toby | Mensaje "Cita de Toby confirmada" y el estado cambia a Confirmada | Mensaje "Cita de Toby confirmada" y estado Confirmada (captura 02) | Aprobado |
| 2 | Registrar consulta con campos vacíos | Agenda → Atender (Luna) → Guardar sin llenar | Errores: síntomas, diagnóstico y temperatura son obligatorios | | |
| 3 | Temperatura fuera de rango | Atender → temperatura 50 → Guardar | Error: la temperatura debe estar entre 30 y 45 | | |
| 4 | Registrar consulta correctamente | Atender (Luna) → llenar datos → marcar "Emitir receta" → Guardar | La consulta se guarda, la cita pasa a Atendida y se abre el formulario de receta | La consulta se guardó, la cita quedó Atendida y se abrió el formulario de receta (capturas 03 y 05) | Aprobado |
| 5 | Emitir receta | Elegir Amoxicilina, dosis, frecuencia y duración → Emitir | Mensaje "Receta REC-000X emitida" y el stock de Amoxicilina baja en 1 | Se emitió la receta REC-0002 y el stock de Amoxicilina bajó de 120 a 119 (capturas 06, 07 y 11) | Aprobado |
| 6 | Veterinario abre consulta ajena | Con lmendoza@vetsystem.test abrir `/veterinario/consultas/1` (consulta de otra veterinaria) | Error 403 | | |
| 7 | Admin registra usuario con correo repetido | admin@vetsystem.test → Usuarios → Nuevo → correo propietario@vetsystem.test | Error: el correo ya está registrado | | |
| 8 | Admin crea un veterinario y este inicia sesión | Crear usuario con rol Veterinario → cerrar sesión → entrar con ese usuario | Ingresa y ve el menú del veterinario | | |
| 9 | Admin elimina su propia cuenta | En Usuarios, la fila del administrador no tiene botón Eliminar | No se puede eliminar la cuenta propia | La fila del administrador no muestra el botón Eliminar (captura 08) | Aprobado |
| 10 | Eliminar medicamento usado en recetas | Medicamentos → Eliminar Metronidazol | Error: no se puede eliminar porque ya figura en recetas | | |
| 11 | Propietario ve el historial clínico | propietario@vetsystem.test → Mis mascotas → Ver (Toby) | Se muestra la consulta "Gastritis leve" y su receta | Se muestra la consulta "Gastritis leve" con la receta REC-0001 (captura 15) | Aprobado |
| 12 | Solicitar cita para una hora pasada | Propietario → Solicitar cita → fecha de hoy y una hora anterior a la actual | Error: esa hora ya pasó | | |
