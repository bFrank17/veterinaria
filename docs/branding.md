# Branding – Paleta de colores (Hito 1)

La paleta se define una sola vez como **variables CSS** en `public/css/branding.css` (`:root`).
Las vistas usan clases (`.btn-primario`, `.tabla`, `.menu`…) y no tienen colores escritos directamente.
Para las páginas del starter kit (login y registro) el color de acento de Flux se configuró en `resources/css/app.css`.

| Rol del color | Variable CSS | HEX | Dónde se aplica |
|---|---|---|---|
| Primario | `--color-primario` | `#0F766E` | Menú, botones principales, encabezados de tablas, enlaces |
| Secundario | `--color-secundario` | `#1E3A5F` | Encabezado, pie de página, títulos, botón secundario |
| Acento | `--color-acento` | `#F59E0B` | Enlace activo del menú, etiquetas (badges), indicadores, foco de campos |
| Fondo | `--color-fondo` | `#F4F7F6` | Fondo general y filas alternas de tablas |
| Texto | `--color-texto` | `#1F2937` | Texto principal |

## Concepto
- **Verde azulado:** salud, confianza y cuidado animal.
- **Azul marino:** seriedad y profesionalismo de la clínica.
- **Ámbar:** calidez y llamada de atención (recordatorios, estados).

## Verificación de legibilidad (contraste WCAG)
| Texto sobre fondo | Contraste aprox. | Resultado |
|---|---|---|
| Blanco `#FFFFFF` sobre primario `#0F766E` | 5.5 : 1 | Cumple AA |
| Blanco `#FFFFFF` sobre secundario `#1E3A5F` | 11.6 : 1 | Cumple AAA |
| Texto `#1F2937` sobre acento `#F59E0B` | 8.2 : 1 | Cumple AAA |
| Texto `#1F2937` sobre fondo `#F4F7F6` | 13.9 : 1 | Cumple AAA |

> Sobre el color de acento se usa texto oscuro (no blanco), porque el blanco no es legible sobre ámbar.
