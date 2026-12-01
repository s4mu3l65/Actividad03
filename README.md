# api-academica-basic (Proyecto 5: HTTP Basic Authentication)

API REST de gestión académica (usuarios, estudiantes, materias y matrículas) en **Laravel 13**, protegida con **HTTP Basic Authentication** mediante un middleware propio (`BasicAuthApi`).

## Requisitos
- PHP 8.3 o superior y Composer
- SQLite (incluido con PHP)

## Instalación y ejecución (PowerShell)
```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item database/database.sqlite -ItemType File -Force
php artisan migrate:fresh --seed
php artisan serve
```
La API queda en `http://localhost:8000/api`.

Usuario de prueba (datos ficticios): `estudiante@correo.com` / `12345678`

## Cómo funciona la autenticación
1. El cliente envía en **cada** solicitud el encabezado `Authorization: Basic base64(correo:contraseña)`.
2. El middleware `app/Http/Middleware/BasicAuthApi.php` lee el encabezado, decodifica las credenciales (separando solo en el primer `:`) y busca al usuario por correo.
3. La contraseña se verifica con `Hash::check` contra el hash almacenado (nunca se guarda ni se devuelve en texto plano).
4. Si es válido, la solicitud continúa y `/api/me` devuelve el usuario autenticado.
5. Si las credenciales faltan, son inválidas o están mal formadas, responde `401` con `WWW-Authenticate: Basic realm="API Academica"`.

No existe token ni sesión: por eso no hay `/login` ni `/logout`. El cliente "cierra sesión" dejando de enviar el encabezado.

## Rutas (todas protegidas)
| Método | Ruta | Descripción |
|---|---|---|
| GET | /api/me | Usuario autenticado |
| GET | /api/estudiantes | Listar estudiantes |
| GET | /api/estudiantes/{id} | Consultar un estudiante |
| POST | /api/estudiantes | Registrar un estudiante |
| GET | /api/materias | Listar materias |
| GET | /api/matriculas | Listar matrículas (con estudiante y materia) |

## Códigos de respuesta
| Código | Uso |
|---|---|
| 200 | Consulta correcta |
| 201 | Estudiante creado |
| 401 | Credenciales ausentes, inválidas o mal formadas |
| 404 | Recurso inexistente |
| 422 | Error de validación |

Decisión técnica: las credenciales mal formadas devuelven **401** (no 400), porque el cliente no logra autenticarse.

## Pruebas
Con `curl.exe` (PowerShell):
```powershell
curl.exe -i -u estudiante@correo.com:12345678 http://localhost:8000/api/me
curl.exe -i -u estudiante@correo.com:mala http://localhost:8000/api/estudiantes
curl.exe -i http://localhost:8000/api/estudiantes
```
Colección lista para **Bruno**: abrir la carpeta `Bruno/` con *Open Collection*, seleccionar el ambiente `local` y ejecutar la colección (Run). Incluye 6 solicitudes con credenciales válidas y 8 casos de error (sin credenciales, contraseña incorrecta, usuario inexistente, Base64 inválido, sin `:`, esquema Bearer, validación 422 y recurso inexistente 404).

Las credenciales de la colección son ficticias y se manejan con variables de ambiente (`base_url`, `basic_user`, `basic_pass`).

## Limitaciones y seguridad
- Base64 **no es cifrado**: un tercero que intercepte la comunicación recupera usuario y contraseña. Debe usarse **solo con HTTPS**. En `APP_ENV=production` el middleware rechaza solicitudes sin HTTPS (403).
- Las credenciales reales viajan en cada solicitud, no un token temporal; si se capturan, se reutilizan hasta cambiar la contraseña.
- No hay expiración, revocación individual ni scopes.
- No incluir credenciales en la URL ni registrar el encabezado `Authorization` en logs.
- Las contraseñas se almacenan con el hashing de Laravel (cast `hashed`) y el campo está oculto en las respuestas (`$hidden`).
- Sin limitación de solicitudes (rate limiting) la API es vulnerable a fuerza bruta; se recomienda añadirlo en producción.

## Estructura
```
app/Http/Middleware/BasicAuthApi.php   Middleware HTTP Basic
app/Http/Controllers/Api/              Controladores de estudiantes, materias y matrículas
app/Models/                            Estudiante, Materia, Matricula, User
database/migrations, factories, seeders
routes/api.php                         Rutas protegidas
Bruno/                                 Colección de pruebas para Bruno
Respuestas-Basic-Auth.md               Preguntas 7 y 10
Columna-Basic-Auth.md                  Columna de la tabla comparativa
```
