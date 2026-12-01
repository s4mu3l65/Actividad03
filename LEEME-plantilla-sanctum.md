# Plantilla base - Proyecto 1 (Sanctum)

Modelo de datos y rutas academicas COMUNES a los cinco proyectos del taller
(usuarios, estudiantes, materias y matriculas) + la autenticacion con Sanctum.

## Contenido

| Ruta | Para que sirve | Compartido con los otros 4 proyectos |
|---|---|---|
| `database/migrations/*estudiantes/materias/matriculas*` | Tablas del negocio | Si |
| `app/Models/Estudiante.php`, `Materia.php`, `Matricula.php` | Modelos y relaciones | Si |
| `database/factories/*` | Datos aleatorios | Si |
| `database/seeders/DatabaseSeeder.php` | Usuarios, materias, estudiantes y matriculas de prueba | Si |
| `app/Http/Controllers/Api/Estudiante|Materia|MatriculaController.php` | Logica academica y validaciones | Si |
| `routes/academico.php` | Rutas academicas SIN middleware | Si |
| `app/Http/Controllers/Api/AuthController.php` | login, me, logout con Sanctum | **No** (cada mecanismo tiene el suyo) |
| `routes/api.php` | Envuelve `academico.php` con `auth:sanctum` | **No** |
| `bruno-sanctum/` | Coleccion de Bruno (22 peticiones con pruebas) | **No** |

## Aplicar sobre el proyecto Laravel (desde la raiz del proyecto, donde esta `artisan`)

    unzip -o plantilla-sanctum.zip
    php artisan migrate
    php artisan db:seed

(O `php artisan migrate:fresh --seed` para reconstruir toda la base.)

## Un cambio manual: respuestas JSON en las rutas de la API

Abrir `bootstrap/app.php`, agregar arriba `use Illuminate\Http\Request;` y dejar `withExceptions` asi:

    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request, Throwable $e) => $request->is('api/*') || $request->expectsJson()
        );
    })

Sin esto, una solicitud sin token y sin el encabezado `Accept: application/json`
puede terminar en una redireccion o en un error 500 en lugar de un 401 en JSON.

## Verificar que `User` tenga HasApiTokens

`php artisan install:api` normalmente lo agrega. En `app/Models/User.php` debe estar:

    use Laravel\Sanctum\HasApiTokens;
    ...
    use HasApiTokens, HasFactory, Notifiable;

## Usuarios de prueba (solo laboratorio local)

| Correo | Contrasena |
|---|---|
| estudiante@correo.com (Juan Perez) | 12345678 |
| profesor@correo.com | 12345678 |

## Para los companeros de los otros proyectos

Copiar a su proyecto: migraciones, modelos, factories, `DatabaseSeeder.php`,
los tres controladores academicos y `routes/academico.php`.
Luego escribir SU `AuthController` y SU `routes/api.php`, que decide con que
middleware se protege `require __DIR__.'/academico.php';`.
En `bruno-sanctum/` cambian el mecanismo de autenticacion, el resto de pruebas se reutiliza.

## Probar con Bruno

1. Bruno -> Open Collection -> carpeta `bruno-sanctum`.
2. Entorno `local` (baseUrl `http://127.0.0.1:8000/api`).
3. `php artisan serve` y clic derecho en la coleccion -> Run.
4. Ejecutar en orden: la carpeta 01 guarda `tokenA`; la 04 prueba la revocacion.
