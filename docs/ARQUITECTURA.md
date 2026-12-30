# Arquitectura final

Diagramas basados en el modelo C4, del más general al más detallado.

## Nivel 1. Contexto

```mermaid
flowchart LR
  P["<b>Personal de soporte</b><br/>[Persona]<br/>Consulta y actualiza el inventario"]
  S["<b>ACA-CUN</b><br/>[Sistema]<br/>Inventario de equipos de cómputo"]
  G["<b>GitHub</b><br/>[Sistema externo]<br/>Código, pipeline e imágenes"]
  P -- "Usa, HTTP o HTTPS" --> S
  G -- "Entrega la imagen de cada versión" --> S
```

## Nivel 2. Contenedores

```mermaid
flowchart TB
  P["<b>Personal de soporte</b><br/>[Persona]"]
  M["<b>Monitoreo</b><br/>[Sistema externo, por conectar]"]
  subgraph D["Servidor con Docker Compose"]
    A["<b>Aplicación web</b><br/>[PHP 8.3, Apache, Laravel 12]<br/>Páginas, reglas y seguridad"]
    B[("<b>Base de datos</b><br/>[MariaDB 11.4]<br/>Equipos, usuarios, sesiones y caché")]
    L["<b>Registros</b><br/>[JSON por stderr]"]
  end
  P -- "Puerto 8080" --> A
  A -- "SQL, red interna" --> B
  A -- "Escribe" --> L
  M -. "Consulta /health" .-> A
```

La base de datos no publica ningún puerto: solo la aplicación puede conectarse.

## Nivel 3. Componentes de la aplicación

```mermaid
flowchart TB
  N["<b>Navegador</b>"]
  subgraph A["Aplicación web"]
    CS["<b>CabecerasSeguras</b><br/>[Middleware]"]
    H["<b>HealthController</b><br/>/health"]
    RS["<b>RegistrarSolicitud</b><br/>[Middleware]<br/>Registro en JSON"]
    AU["<b>Autenticación</b><br/>[Laravel Breeze]<br/>Ingreso, cuentas y PermitirRegistro"]
    EC["<b>EquipoController</b><br/>Crear, ver, editar y eliminar"]
    ER["<b>EquipoRequest</b><br/>Validación"]
    EM["<b>Equipo</b> y <b>EstadoEquipo</b><br/>[Modelo y enum]"]
    V["<b>Vistas</b><br/>[Blade y Tailwind]"]
  end
  B[("<b>Base de datos</b>")]
  N --> CS
  CS --> H
  CS --> RS
  RS --> AU
  AU -- "Con sesión iniciada" --> EC
  EC --> ER
  EC --> EM
  EC --> V
  EM --> B
  AU --> B
  H --> B
```

## Entrega de una versión

```mermaid
flowchart LR
  R["Rama y<br/>Pull Request"] --> C["Estilo, pruebas<br/>y dependencias"]
  R --> S["Búsqueda de<br/>contraseñas"]
  R --> D["Docker, E2E,<br/>carga y escaneo"]
  C --> M["Unión<br/>a main"]
  S --> M
  D --> M
  M -- "Se repiten las tres revisiones" --> I["Imagen en ghcr.io<br/>con el ID del commit"]
  I -- "Paso manual" --> V["Servidor"]
```

## Decisiones

| Decisión | Motivo | Consecuencia |
|---|---|---|
| Una sola aplicación | Un equipo pequeño y un solo módulo | Fácil de operar; se escala completa |
| Sesiones y caché en la base de datos | Evita otro servicio, como Redis | Si cae la base de datos, nadie puede ingresar |
| Imagen identificada por commit | Se sabe qué código corre y se puede volver atrás | Hay que indicar la versión al desplegar |
| Migraciones al iniciar | Ningún despliegue queda sin ellas | Volver atrás no las deshace |
| `/health` sin sesión | Responde aunque falle la base de datos | Es público; no muestra datos del inventario |
