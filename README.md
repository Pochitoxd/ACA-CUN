# ACA-CUN: inventario de equipos

[![CI/CD](https://github.com/Pochitoxd/ACA-CUN/actions/workflows/ci.yml/badge.svg)](https://github.com/Pochitoxd/ACA-CUN/actions/workflows/ci.yml)

Aplicación web para registrar los equipos de cómputo de una organización: serial, marca, modelo, usuario, área, nombre de red, IP y estado.
Solo las personas con cuenta pueden ver o cambiar el inventario.

Proyecto de la asignatura Refinamiento en Producción de Software, CUN.

| Documento | Contenido |
|---|---|
| [Arquitectura](docs/ARQUITECTURA.md) | Diagramas C4 y de despliegue |
| [Runbook](docs/RUNBOOK.md) | Qué hacer si algo falla en producción |
| [Production Readiness](docs/PRODUCTION_READINESS.md) | Lista de verificación y decisión Go/No-Go |

## Tecnologías

PHP 8.2 o superior, Laravel 12, MySQL o MariaDB, Blade, Tailwind CSS 3, Alpine.js y Vite.
Pruebas con Pest, Playwright y k6. Despliegue con Docker y GitHub Actions.

## Instalación local

Se necesita PHP 8.2+, Composer, Node.js 20.19+ y MySQL o MariaDB (por ejemplo, con XAMPP).

1. Cree una base de datos vacía llamada `aca_cun`.
2. Ejecute en la terminal:

```bash
git clone https://github.com/Pochitoxd/ACA-CUN.git
cd ACA-CUN
composer install
npm ci
```

3. Copie `.env.example` como `.env` y revise los datos de conexión.
4. Prepare la aplicación e iníciela:

```bash
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

Abra <http://127.0.0.1:8000> y cree una cuenta en **Register**.

## Variables de entorno

Los archivos `.env` y `.env.docker` contienen claves y no se suben a Git.

| Variable | Uso | Local | Producción |
|---|---|---|---|
| `APP_KEY` | Clave de cifrado. Una distinta en cada ambiente | Generada | Generada |
| `APP_ENV` | Ambiente | `local` | `production` |
| `APP_DEBUG` | Muestra detalles internos de los errores | `true` | `false` |
| `APP_URL` | Dirección pública | `http://localhost:8000` | La del servidor |
| `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Conexión a la base de datos | Las de su equipo | Las define `compose.yaml` |
| `CLAVE_BD` | Clave de la base de datos en Docker | No aplica | Obligatoria |
| `REGISTRO_ABIERTO` | Permite que cualquiera cree una cuenta | `true` | `false` |
| `SESSION_SECURE_COOKIE` | Envía la sesión solo por HTTPS | `false` | `true` con HTTPS |
| `LOG_CHANNEL`, `LOG_STDERR_FORMATTER` | Destino y formato de los registros | `stack` | `stderr`, en JSON |
| `IMAGEN`, `VERSION` | Imagen de Docker que se ejecuta | No aplica | Identificador del commit |

## Pruebas

```bash
php artisan test              # Unitarias y de integración
vendor/bin/pest --coverage    # Con cobertura; necesita PCOV o Xdebug
vendor/bin/pint --test        # Estilo del código
composer audit                # Vulnerabilidades en librerías de PHP
npm audit                     # Vulnerabilidades en librerías de JavaScript
```

Las pruebas E2E y de carga necesitan la aplicación en Docker con los datos de ejemplo.
`DEMO_PASSWORD` es la clave que usted elija para la cuenta de ejemplo; debe estar definida como variable de entorno en su terminal.

```bash
docker compose --env-file .env.docker exec -e DEMO_PASSWORD app php artisan db:seed --class=DemoSeeder --force
npx playwright install chromium
npm run test:e2e
k6 run -e DEMO_PASSWORD=$DEMO_PASSWORD tests/carga/equipos.js
```

No cargue los datos de ejemplo en un servidor con información real.

## Despliegue con Docker

1. Copie `.env.docker.example` como `.env.docker` y complete `APP_KEY` y `CLAVE_BD`.
2. Construya e inicie:

```bash
docker compose --env-file .env.docker up -d --build --wait
```

3. Verifique que <http://localhost:8080/health> responda `"estado":"ok"`.
4. Cree la primera cuenta. La contraseña se pide en pantalla:

```bash
docker compose --env-file .env.docker exec app php artisan usuario:crear "Nombre" correo@ejemplo.com
```

Las migraciones se ejecutan solas al iniciar el contenedor.

### Usar la imagen publicada

Cada cambio en `main` que pasa todas las revisiones publica una imagen con el identificador del commit. En `.env.docker`:

```bash
IMAGEN=ghcr.io/pochitoxd/aca-cun
VERSION=<identificador completo del commit>
```

```bash
docker compose --env-file .env.docker pull app
docker compose --env-file .env.docker up -d --no-build --wait
```

Si la imagen es privada, primero inicie sesión con `docker login ghcr.io`.
Para volver a una versión anterior, siga el [runbook](docs/RUNBOOK.md#volver-a-la-versión-anterior).

## Pipeline

| Trabajo | Qué revisa |
|---|---|
| Estilo, pruebas y dependencias | Pint, Pest con cobertura mínima de 70 %, `composer audit` y `npm audit` |
| Buscar contraseñas en el historial | Gitleaks sobre todos los commits |
| Docker, E2E, carga y escaneo | Contenedor, `/health`, Playwright, k6 y Trivy |
| Publicar la imagen | Solo en `main` y si los tres anteriores pasan |

Los cambios entran por Pull Request desde una rama propia, con mensajes como `feat:`, `fix:`, `test:` o `docs:`.
