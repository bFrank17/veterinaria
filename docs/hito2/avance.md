# Tabla de avance del módulo del cliente – Hito 2

Módulo principal del cliente: **Propietario de mascotas**. Rama de trabajo: `feature/modulo-cliente`.

| Funcionalidad del módulo | Estado | Commit o pull request | Observaciones |
|---|---|---|---|
| Listado de mis mascotas (desde la BD) | Completada | feat: listado, registro, detalle y edicion de mascotas con base de datos; fix: corrige la ubicacion de las vistas | Solo muestra las mascotas del propietario autenticado. Evidencia: Figura 2 del informe |
| Registrar mascota | Completada | feat: listado, registro, detalle y edicion de mascotas con base de datos | Valida los campos y muestra mensaje de éxito. Evidencia: Figuras 3 y 11 del informe |
| Ver detalle e historial de citas de una mascota | Completada | feat: listado, registro, detalle y edicion de mascotas con base de datos | Devuelve 403 si la mascota es de otro propietario. Evidencia: Figura 4 del informe |
| Editar datos de la mascota | Completada | feat: listado, registro, detalle y edicion de mascotas con base de datos | Reutiliza el formulario de registro. Evidencia: Figura 5 del informe |
| Solicitar cita | Completada | feat: solicitud, listado, filtro y cancelacion de citas del cliente | Verifica que el veterinario no tenga otra cita a la misma hora. Evidencia: Figuras 7 y 15 del informe |
| Listado de mis citas con filtro por estado | Completada | feat: solicitud, listado, filtro y cancelacion de citas del cliente | Filtros: todas, pendiente, confirmada, atendida, cancelada. Evidencia: Figura 6 del informe |
| Cancelar cita | Completada | feat: solicitud, listado, filtro y cancelacion de citas del cliente | Solo citas pendientes o confirmadas. Evidencia: Figura 6 del informe |
| Dashboard del cliente con datos reales | Completada | feat: dashboard del propietario con datos reales y proxima cita | Conteos y próxima cita desde la BD. Evidencia: Figura 1 del informe |
| Recordatorios de vacunación por correo | Pendiente | — | Planificado para el siguiente hito |
| Descargar receta en PDF | Pendiente | — | Depende del módulo del veterinario |

Todos los cambios se integraron en `main` mediante pull requests desde `feature/modulo-cliente`.
