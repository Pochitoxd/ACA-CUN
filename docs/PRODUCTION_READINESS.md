# Production Readiness

Evaluación del 29 de diciembre de 2026, sobre el commit `fd300a9`.

| Área | Criterio | Estado | Evidencia |
|---|---|---|---|
| Calidad | Estilo sin fallas | Cumple | Pint en el pipeline |
| Calidad | Cobertura mínima de 70 % | Cumple | 57 pruebas; 93,5 % |
| Calidad | Flujo principal probado en un navegador | Cumple | Playwright en el pipeline |
| Rendimiento | p95 menor a 500 ms | Cumple | 39,6 ms; 342,1 solicitudes por segundo |
| Rendimiento | Menos de 1 % de errores | Cumple | 0 % en 10.345 solicitudes |
| Seguridad | Inventario protegido con sesión | Cumple | Pruebas de acceso |
| Seguridad | Librerías sin avisos conocidos | Cumple | `composer audit` y `npm audit` |
| Seguridad | Sin contraseñas en el historial | Cumple | Gitleaks |
| Seguridad | Imagen sin fallas críticas corregibles | Cumple | Trivy |
| Seguridad | Cabeceras seguras y registro público cerrado | Cumple | `SeguridadTest` |
| Seguridad | HTTPS | **Pendiente** | Necesita dominio y certificado |
| Seguridad | Roles por usuario | **Pendiente** | Toda cuenta puede editar y eliminar |
| Operación | `/health` y registros en JSON | Cumple | Pipeline |
| Operación | Imagen con versión identificable | Cumple | `ghcr.io/pochitoxd/aca-cun` |
| Operación | Procedimientos ante fallas | Cumple | [Runbook](RUNBOOK.md) |
| Operación | Regreso a la versión anterior ensayado | **Pendiente** | Escrito, sin ensayar en un servidor |
| Operación | Respaldos automáticos y restauración ensayada | **Pendiente** | Comandos escritos, sin programar |
| Operación | Alertas automáticas | **Pendiente** | Falta conectar un monitor a `/health` |

## Decisión

**GO condicionado:** puede usarse como piloto en una red interna, con pocas cuentas de confianza y un respaldo diario.

**NO-GO para publicarla en internet** hasta completar:

1. HTTPS y `SESSION_SECURE_COOKIE=true`.
2. Respaldos automáticos, con una restauración ensayada.
3. Un ensayo de regreso a la versión anterior.
4. Un monitor que avise cuando `/health` falle.
5. Roles que limiten quién puede eliminar equipos.

La aplicación cumple los límites de calidad, rendimiento y seguridad que revisa el pipeline. Lo pendiente depende del servidor donde se instale, salvo los roles, que necesitan desarrollo.
