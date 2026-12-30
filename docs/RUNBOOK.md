# Runbook: qué hacer si algo falla

Ejecute los comandos en la carpeta del proyecto, dentro del servidor.

## Primeros dos minutos

```bash
docker compose --env-file .env.docker ps
curl -i http://localhost:8080/health
docker compose --env-file .env.docker logs --since 15m --no-log-prefix app
```

| Lo que se ve | Vaya a |
|---|---|
| `/health` no responde | [La aplicación está caída](#la-aplicación-está-caída) |
| `/health` responde 503 | [Falla la base de datos](#falla-la-base-de-datos) |
| `/health` responde 200, pero hay errores al usarla | [Errores 5xx](#errores-5xx) |
| Funciona, pero lenta | [Saturación](#saturación) |
| Empezó justo después de un despliegue | [Volver a la versión anterior](#volver-a-la-versión-anterior) |

Anote la hora de inicio, los síntomas y el valor `version` de `/health`.

**No ejecute `docker compose down -v`:** la opción `-v` borra la base de datos.

## Gravedad

| Nivel | Ejemplo | Atender en |
|---|---|---|
| Alta | Nadie puede entrar, o hay pérdida o exposición de datos | De inmediato |
| Media | Falla una función o está muy lenta | El mismo día |
| Baja | Detalle visual | Siguiente versión |

## La aplicación está caída

1. Busque el motivo en los registros: `docker compose --env-file .env.docker logs --tail 100 app`
2. Si dice que falta `APP_KEY` o `CLAVE_BD`, complete `.env.docker`.
3. Si falla una migración, no la repita a ciegas: [vuelva a la versión anterior](#volver-a-la-versión-anterior).
4. Si no hay un motivo claro, reinicie: `docker compose --env-file .env.docker up -d --wait`
5. Si no inicia, revise el espacio con `df -h` y `docker system df`.

Docker reinicia el contenedor si el proceso termina, pero no si queda en `unhealthy`. En ese caso use `restart app`.

## Falla la base de datos

1. Revise: `docker compose --env-file .env.docker logs --tail 100 db`
2. Si está detenida: `docker compose --env-file .env.docker up -d --wait db`
3. Si dice `Access denied`, alguien cambió `CLAVE_BD`. Restaure el valor anterior: cambiarlo en el archivo no cambia la clave ya guardada en la base de datos.
4. Si no hay espacio en disco, libérelo antes de reiniciar.

`/health` vuelve a 200 sin reiniciar la aplicación.

## Errores 5xx

1. Busque las solicitudes fallidas:

```bash
docker compose --env-file .env.docker logs --since 1h --no-log-prefix app | grep '"estado":5'
```

2. Copie el `solicitud_id` y busque todo lo que ocurrió en esa solicitud:

```bash
docker compose --env-file .env.docker logs --since 1h --no-log-prefix app | grep 'SOLICITUD_ID'
```

3. Si empezó con la última versión, vuelva a la anterior.
4. Si no, reprodúzcalo en un equipo local, escriba una prueba que falle y corríjalo por Pull Request.

No active `APP_DEBUG` en producción: mostraría consultas y datos internos a los usuarios.

## Saturación

Señales: p95 mayor a 500 ms, que es el límite de la prueba de carga, o CPU o memoria al máximo.

1. Mida: `docker stats --no-stream`
2. Busque la ruta lenta en el campo `duracion_ms` de los registros.
3. Si la carga es de la aplicación, reiníciela con `restart app` para aliviarla.
4. Si es de la base de datos, revise las consultas activas:

```bash
docker compose --env-file .env.docker exec db sh -c 'mariadb -u aca_cun -p"$MARIADB_PASSWORD" -e "SHOW FULL PROCESSLIST"'
```

5. Si se repite con uso normal, aumente los recursos del servidor y repita la prueba de carga.

## Falla un despliegue

- **Falló en GitHub Actions:** producción no cambió. Abra el trabajo en rojo y corrija la causa.
- **`error from registry: denied` al publicar la imagen por primera vez:** use **Re-run failed jobs** una vez. Ocurrió el 29 de diciembre de 2026 y así se resolvió.
- **Falló en el servidor:** vuelva a la versión anterior.

## Volver a la versión anterior

1. Haga un [respaldo](#respaldo-y-restauración).
2. Busque el identificador del último commit que funcionaba en la pestaña **Actions**, en una ejecución verde de `main`.
3. En `.env.docker`, escriba:

```bash
IMAGEN=ghcr.io/pochitoxd/aca-cun
VERSION=<identificador anterior>
```

4. Aplique y confirme que `/health` muestre esa `version`:

```bash
docker compose --env-file .env.docker pull app
docker compose --env-file .env.docker up -d --no-build --wait
curl http://localhost:8080/health
```

Esto cambia el código, pero no deshace las migraciones. Si la versión nueva cambió las tablas, compruebe que la anterior funcione con ellas.

## Respaldo y restauración

Respaldar, a diario y antes de cada despliegue:

```bash
docker compose --env-file .env.docker exec -T db sh -c 'mariadb-dump --single-transaction -u aca_cun -p"$MARIADB_PASSWORD" aca_cun' > respaldo.sql
```

Restaurar. **Reemplaza los datos actuales:**

```bash
docker compose --env-file .env.docker exec -T db sh -c 'mariadb -u aca_cun -p"$MARIADB_PASSWORD" aca_cun' < respaldo.sql
```

El respaldo contiene datos personales: guárdelo fuera del servidor y nunca en Git.

## Posible filtración de una clave

1. Cambie la clave afectada primero. Borrarla de Git no basta.
2. Si es `APP_KEY`, genere otra; todos deberán iniciar sesión de nuevo.
3. Revise los registros de ese periodo.
4. Averigüe por qué Gitleaks no la detuvo.

## Al terminar

Confirme que `/health` responde 200, que se puede iniciar sesión y que la lista de equipos carga. Luego escriba qué pasó, a qué hora, la causa, la solución y qué prueba evitará que se repita.
