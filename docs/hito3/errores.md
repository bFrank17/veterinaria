# Registro de errores corregidos – Hito 3

| N.º | Error encontrado | Cómo se detectó | Causa y solución | Commit |
|---|---|---|---|---|
| 1 | Al entrar a "Mis mascotas" aparecía el error 500 *Mascota::edad must return a relationship instance* | Probando el módulo del cliente después de integrar la rama | Las vistas nuevas estaban en una subcarpeta repetida (`mascotas/mascotas`) y Laravel seguía usando las vistas del Hito 1. Se movieron a su carpeta correcta | `b39dfb8` fix: corrige la ubicacion de las vistas del modulo cliente |
| 2 | Una mascota con menos de un mes mostraba "0 meses" de edad | Registrando una mascota nacida hace pocos días | El cálculo de edad no contemplaba el caso de 0 meses. Se muestra "menos de 1 mes" | `42db1fd` fix: muestra 'menos de 1 mes' en mascotas recien nacidas |
| 3 | Se podía solicitar una cita para hoy a una hora que ya había pasado | Caso de prueba de solicitar cita con la fecha actual | La validación solo revisaba la fecha. Se agregó la comparación con la hora actual | `bc40c02` fix: impide solicitar citas para una hora que ya paso |
| 4 | En la noche, la agenda de "hoy" mostraba las citas del día siguiente | Revisando la agenda del veterinario después de las 7 p. m. | La aplicación usaba la zona horaria UTC (5 horas adelante de Lima). Se configuró `America/Lima` | `6d60228` fix: usa la zona horaria de Lima para fechas y horas de las citas |
