# api-academica-sanctum

**Proyecto 1 · Autenticación con token personal (Laravel Sanctum)**

Taller de autenticación en APIs REST · Tecnologías y Sistemas Web III (ITI-621)

API REST de gestión académica (usuarios, estudiantes, materias y matrículas) construida con
**Laravel 13**. Las rutas académicas solo responden a quien presente un token personal válido,
emitido por **Laravel Sanctum** al iniciar sesión.

| | |
|---|---|
| **Mecanismo** | Token personal (Bearer) con Laravel Sanctum |
| **Qué identifica** | A una persona usuaria del sistema |
| **Cómo viaja la credencial** | Encabezado `Authorization: Bearer <token>` |
| **Dónde se valida** | Middleware `auth:sanctum`, contra la tabla `personal_access_tokens` |
| **Expiración** | Por defecto no expira (clave `expiration` en `config/sanctum.php`) |
| **Revocación** | `POST /api/logout` borra el token con el que se hizo la solicitud |

## Requisitos

- PHP 8.3 o superior
- Composer
- SQLite (extensión `pdo_sqlite` de PHP)
- Bruno (o Postman) para las pruebas

## Instalación

```bash
git clone https://github.com/s4mu3l65/Actividad03.git
cd Actividad03

composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
```

En `.env` debe estar `DB_CONNECTION=sqlite`. Después:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

La API queda en `http://127.0.0.1:8000/api`.

> `migrate:fresh` elimina todas las tablas. Úselo solo en la base de datos de práctica.

## Usuarios de prueba

Solo para el laboratorio local. No deben usarse en producción.

| Correo | Contraseña |
|---|---|
| `estudiante@correo.com` (Juan Pérez) | `12345678` |
| `profesor@correo.com` | `12345678` |

El seeder también crea 5 materias, 10 estudiantes y 20 matrículas.

## Endpoints

| Método | Ruta | Descripción | Acceso |
|---|---|---|---|
| POST | `/api/login` | Obtener un token personal | Público |
| POST | `/api/logout` | Revocar el token actual | Protegido |
| GET | `/api/me` | Usuario autenticado | Protegido |
| GET | `/api/estudiantes` | Listar estudiantes (paginado, 10 por página) | Protegido |
| GET | `/api/estudiantes/{id}` | Consultar un estudiante | Protegido |
| POST | `/api/estudiantes` | Registrar un estudiante | Protegido |
| PUT/PATCH | `/api/estudiantes/{id}` | Actualizar un estudiante | Protegido |
| DELETE | `/api/estudiantes/{id}` | Eliminar un estudiante | Protegido |
| GET | `/api/materias`, `/api/materias/{id}` | Listar o consultar materias | Protegido |
| GET | `/api/matriculas`, `/api/matriculas/{id}` | Listar o consultar matrículas | Protegido |

Con `php artisan route:list --path=api` se puede ver la lista completa.

## Ciclo de vida del token

**1. Generación.** Se envían correo y contraseña a `POST /api/login`:

```json
{ "email": "estudiante@correo.com", "password": "12345678" }
```

Si son correctas, la respuesta incluye el token. Es la única vez que se muestra completo:

```json
{
  "message": "Autenticación exitosa",
  "user": { "id": 1, "name": "Juan Pérez", "email": "estudiante@correo.com" },
