# Bitácora de desarrollo


## Hito 1

| Fecha | Actividad realizada | Responsable | Tiempo | Dificultades y solución |
|---|---|---|---|---|
| 22/10/2026 | Creación del proyecto con el Starter Kit Livewire y prueba de login/registro | Atencia Ponce, Franklin | — | Error al compilar estilos: se ejecutó `npm install && npm run build`. |
| 29/10/2026 | Migración para agregar el campo `rol` a `users` y seeder de usuarios de prueba | Atencia Ponce, Franklin | — | El registro no asignaba rol: se agregó `'rol' => 'propietario'` en `CreateNewUser`. |
| 29/10/2026 | Middleware `VerificarRol` y rutas agrupadas por tipo de usuario | Atencia Ponce, Franklin | — | Un usuario podía abrir otra vista escribiendo la URL: se protegió con `rol:<tipo>` y se respondió 403. |
| 03/11/2026 | Layout común (`plantilla`), menú con `@auth`/`@guest` y vistas por módulo | Atencia Ponce, Franklin | — | Se repetía el menú en cada vista: se movió a `partials/menu` y se usó `@include`. |
| 04/11/2026 | Formularios con `@csrf` y validación, tablas con arreglos estáticos | Atencia Ponce, Franklin | — | Mensajes de validación en inglés: se agregó `lang/es/validation.php` y `APP_LOCALE=es`. |
| 05/11/2026 | Paleta de colores en variables CSS y documentación (branding, navegación, README) | Atencia Ponce, Franklin | — | El texto blanco no se leía sobre ámbar: se usó texto oscuro sobre el color de acento. |

## Hito 2 – Módulo principal del cliente

| Fecha | Actividad realizada | Responsable | Tiempo | Dificultades y solución |
|---|---|---|---|---|
| 10/11/2026 | Migraciones, modelos Mascota y Cita, seeders con datos de prueba | Atencia Ponce, Franklin | 1 h 30 min | En la PC nueva `npm run build` fallaba por Node 18: se instaló Node 26 portable en Laragon. |
| 10/11/2026 | CRUD de mascotas y solicitud/cancelación de citas conectados a la BD | Atencia Ponce, Franklin | 2 h | Un propietario podía abrir mascotas ajenas cambiando el id en la URL: se verificó el dueño y se respondió 403. |
| 10/11/2026 | Pruebas del módulo y capturas de evidencias | Atencia Ponce, Franklin | 45 min | Las vistas nuevas no se mostraban porque estaban en una subcarpeta repetida: se movieron a su carpeta correcta (commit fix). |
| 12/11/2026 | Informe de evidencias y actualización de documentación | Atencia Ponce, Franklin | 1 h | La rama del Hito 2 no tenía las capturas del Hito 1: se integró main en la rama con `git merge main`. |

## Hito 3 – Módulos del veterinario y del administrador

| Fecha | Actividad realizada | Responsable | Tiempo | Dificultades y solución |
|---|---|---|---|---|
| 17/11/2026 | Migraciones y modelos de consultas, recetas y medicamentos; agenda del veterinario | Atencia Ponce, Franklin | 1 h | Las citas de "hoy" no coincidían en la noche porque la app estaba en UTC: se configuró la zona horaria America/Lima. |
| 17/11/2026 | Consultas con historial clínico, recetas con control de stock y CRUD del administrador | Atencia Ponce, Franklin | 1 h 30 min | Se podía eliminar un medicamento usado en recetas: se valida antes de eliminar. |
| 17/11/2026 | Documentación del Hito 3 (avance, pruebas, errores, plan) | Atencia Ponce, Franklin | 30 min | — |
| | | | | |
