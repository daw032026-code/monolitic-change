# CHANGE.ORG con Docker (aplicación monolítica)

Aplicación Laravel 12 (backend + vistas Blade) desplegada con Docker.

## Requisitos

Solo **Docker Desktop**. No hace falta instalar PHP, Composer, Node.js, Apache ni MySQL.

## Contenedores

| Servicio | Imagen                         | Puerto | Función                      |
|----------|--------------------------------|--------|------------------------------|
| `app`    | propia (`php:8.3-apache`)      | 8000   | Laravel servido por Apache   |
| `db`     | `mysql:8.4`                    | 3307   | Base de datos MySQL          |

Node.js y Composer solo se usan al construir la imagen.

Volúmenes:
- `db_data`: datos de MySQL.
- `imagenes`: fotos de las peticiones (`public/imagenes`).

## Archivos

- `Dockerfile`: construye la imagen de la aplicación.
- `docker-compose.yml`: define los contenedores `changeorg_app` y `changeorg_db`.
- `docker/000-default.conf`: Apache sirve la carpeta `public` de Laravel.
- `docker/uploads.ini`: permite subir imágenes de hasta 10 MB.
- `.env`: configuración de Laravel. Compose pasa sus variables al contenedor con env_file (las líneas comentadas se ignoran).

## Docker o XAMPP

En el `.env` hay dos bloques de conexión a la base de datos. Hay que dejar sin comentar solo el que se vaya a usar:

- **XAMPP**: `DB_HOST=127.0.0.1`, base `laravel_changeorg2`, usuario `root`.
- **Docker**: `DB_HOST=db` (nombre del servicio), base `changeorg`, usuario `changeorg`.

Después de cambiarlo, si estás en Docker, aplícalo con `docker compose up -d`.

## Pasos

1. Copiar la plantilla de configuración:

   ```powershell
   copy .env.example .env
   ```

   Rellenar `APP_KEY` y dejar activo el bloque de Docker. `DB_PASSWORD` debe coincidir con `MYSQL_PASSWORD` del `docker-compose.yml`.

2. Construir y arrancar los contenedores:

   ```powershell
   docker compose up -d --build
   ```

3. Solo la primera vez, crear las tablas y las categorías:

   ```powershell
   docker compose exec app php artisan migrate
   ```

   ```powershell
   docker compose exec app php artisan db:seed --class=CategoriaSeeder
   ```

4. Abrir <http://localhost:8000>

Para ver la base de datos desde PhpStorm: host `localhost`, puerto `3307`, usuario `changeorg`.

## Prueba de persistencia

```powershell
docker compose down
```

```powershell
docker compose up -d
```

Los datos y las imágenes siguen ahí porque `down` no borra los volúmenes.

## Comandos útiles

- `docker compose ps`: ver los contenedores.
- `docker compose logs app`: ver los logs de la aplicación.
- `docker compose down -v`: borrar también los volúmenes (se pierden los datos).
