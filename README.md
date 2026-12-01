# Proyecto 4 — Autenticación mediante API Key (Laravel 13)

API académica en la que una aplicación externa (por ejemplo, el *Sistema de Biblioteca*) consulta la lista de materias presentando una **API Key** en el encabezado `X-API-Key`.

> Una API Key identifica a una **aplicación**, no a una persona. No sustituye el inicio de sesión de un usuario ni debe confundirse con una contraseña.

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

`php artisan migrate --seed` crea las tablas, carga cinco materias y registra dos aplicaciones de prueba. **Las API Keys se imprimen una sola vez en la consola** al ejecutar el seeder; cópielas de inmediato (si las pierde, ejecute `php artisan migrate:fresh --seed`).

## Rutas

| Método | Ruta            | Acceso                | Descripción                         |
|--------|-----------------|-----------------------|-------------------------------------|
| GET    | `/api/ping`     | Público               | Comprobación de que la API responde |
| GET    | `/api/materias` | Protegido (API Key)   | Lista de materias                   |

Ejemplo:

```bash
curl -H "X-API-Key: ak_xxxxxxxx" http://localhost:8000/api/materias
```

## Cómo funciona

1. **Generación**: `ApiClient::generate()` crea la clave `ak_` + 40 caracteres aleatorios de `Str::random()` (generador criptográficamente seguro).
2. **Almacenamiento**: solo se guarda el **hash SHA-256** (`key_hash`) y un prefijo de 8 caracteres (`key_prefix`) para identificarla en listados. La clave completa no se almacena ni se puede recuperar.
3. **Validación** (`app/Http/Middleware/ValidateApiKey.php`): lee `X-API-Key`, calcula su SHA-256 y busca el hash en `api_clients`.
4. **Rechazo**: encabezado ausente, clave inexistente o clave desactivada → `401 Unauthorized` con JSON.
5. **Rate limiting**: 60 solicitudes por minuto **por consumidor** (no por IP); al excederlo responde `429` con `Retry-After`.
6. **Registro de uso**: cada solicitud autorizada guarda consumidor, método, ruta, estado e IP en `api_usage_logs`. La clave nunca se escribe en logs ni en base de datos; los intentos rechazados solo registran IP y ruta.

> ¿Por qué SHA-256 y no bcrypt? Las contraseñas las elige una persona y son débiles, por eso se usan hashes lentos. La API Key es aleatoria y de alta entropía, y debe buscarse por índice en cada solicitud; SHA-256 es adecuado y rápido para ese caso.

## Gestión de claves (mecanismo administrativo)

```bash
php artisan apikey:create "Sistema de Biblioteca"   # genera y muestra la clave UNA vez
php artisan apikey:list                              # lista consumidores (solo prefijo)
php artisan apikey:deactivate 1                      # desactiva la clave del consumidor 1
```

**Revocación**: `apikey:deactivate` marca `activa = false`; la clave deja de funcionar de inmediato en la siguiente solicitud (401).

## Pruebas

Pruebas automáticas:

```bash
php artisan test --filter=ApiKeyAuthTest
```

Pruebas manuales con **Bruno**:

1. En Bruno: *Open Collection* y seleccione la carpeta `bruno/API-Key`.
2. Elija el ambiente **local** (arriba a la derecha) y complete las variables secretas `api_key` y `api_key_other` con las claves que imprimió el seeder (las claves secretas se guardan solo en su equipo, no en el repositorio).
3. Ejecute las solicitudes en orden (o *Run Collection*); cada una incluye *assertions* con el código esperado.

| Prueba mínima del taller                         | Solicitud en la colección          | Resultado esperado |
|--------------------------------------------------|------------------------------------|--------------------|
| Rutas no protegidas no requieren clave           | 01 Ping - publico                  | 200                |
| `/materias` con API Key válida                   | 02 Materias - clave valida         | 200                |
| `/materias` sin encabezado                       | 03 Materias - sin encabezado       | 401                |
| `/materias` con clave incorrecta                 | 04 Materias - clave incorrecta     | 401                |
| Clave de otra aplicación                         | 05 Materias - clave de otra app    | 200, otro `consumer` |
| Desactivar clave y comprobar que deja de servir  | 06 Materias - clave desactivada    | 401                |

Para la prueba de desactivación: ejecute la solicitud 05 (200), luego `php artisan apikey:deactivate 2` y ejecute la 06 (401). Tome capturas de cada resultado como evidencia.

## Seguridad

- Enviar la API Key **siempre por HTTPS** fuera del entorno local (`php artisan serve` usa HTTP solo para desarrollo); por HTTP puede ser interceptada en tránsito.
- No colocar la clave en la URL (quedaría en historiales y logs de servidores).
- No subir `.env` ni claves reales a Git (`.env` ya está en `.gitignore`).
- Una clave filtrada se revoca con `apikey:deactivate` y se emite una nueva con `apikey:create`.

## Archivos del proyecto

- `database/migrations/*_create_api_clients_table.php` — consumidores autorizados
- `database/migrations/*_create_api_usage_logs_table.php` — registro de uso
- `app/Models/ApiClient.php` — generación, hash y búsqueda de claves
- `app/Http/Middleware/ValidateApiKey.php` — validación, rate limiting y registro
- `app/Console/Commands/ApiKey*.php` — creación, listado y desactivación
- `database/seeders/` — materias y aplicaciones de prueba
- `routes/api.php` — rutas públicas y protegidas
- `bruno/API-Key/` — colección de Bruno con las pruebas del taller
