# API Académica - Autenticación JWT

## Descripción

Proyecto desarrollado como parte de la Actividad 03:
Taller de autenticación de APIs con Laravel 13.

Implementa un sistema de autenticación mediante JWT
(JSON Web Token) para proteger los recursos de una
API REST de gestión académica.

## Tecnologías utilizadas

- Laravel 13
- PHP 8.4
- Composer
- SQLite
- php-open-source-saver/jwt-auth
- Bruno
- Git y GitHub

## Instalación

Clonar el repositorio:

```bash
git clone https://github.com/s4mu3l65/Actividad03.git
cd Actividad03
git switch feature/jwt
cd api-academica-jwt
```

Instalar las dependencias:

```bash
composer install
```

Crear el archivo de configuración en PowerShell:

```powershell
Copy-Item .env.example .env
```

Generar las claves:

```bash
php artisan key:generate
php artisan jwt:secret
```

Crear la base de datos SQLite en PowerShell,
si todavía no existe:

```powershell
if (!(Test-Path database/database.sqlite)) {
    New-Item database/database.sqlite -ItemType File
}
```

Ejecutar las migraciones y seeders:

```bash
php artisan migrate --seed
```

Iniciar el servidor:

```bash
php artisan serve --port=8001
```

URL base:

http://127.0.0.1:8001/api

## Usuario de prueba

- Correo: admin@academia.test
- Contraseña: Admin12345

Estas credenciales son exclusivamente para pruebas locales.

## Configuración JWT

| Parámetro | Valor |
|---|---|
| Algoritmo | HS256 |
| Vigencia del token | 60 minutos |
| Ventana de renovación | 14 días |
| Blacklist | Habilitada |
| Guard | api |

## Endpoints disponibles

| Método | Endpoint | Autenticación |
|---|---|---|
| POST | /api/login | Pública |
| GET | /api/me | JWT |
| GET | /api/estudiantes | JWT |
| GET | /api/estudiantes/{id} | JWT |
| POST | /api/estudiantes | JWT |
| GET | /api/materias | JWT |
| GET | /api/matriculas | JWT |
| POST | /api/refresh | JWT renovable |
| POST | /api/logout | JWT |

## Funcionamiento de JWT

El usuario envía sus credenciales al endpoint de login.
Laravel verifica las credenciales y genera un token
firmado digitalmente.

El cliente debe enviar el token en las solicitudes
protegidas mediante el encabezado:

Authorization: Bearer TOKEN

El sistema verifica la firma, la vigencia y el estado
del token antes de permitir el acceso.

El token incluye claims como sub, iat y exp.
No almacena contraseñas ni información confidencial.

## Renovación e invalidación

El endpoint /api/refresh permite generar un nuevo
token dentro de la ventana de renovación.

El endpoint /api/logout invalida el token mediante
el mecanismo de blacklist de la biblioteca JWT.

## Pruebas realizadas

Las pruebas se realizaron utilizando Bruno.

| Prueba | Resultado HTTP |
|---|---|
| Login correcto | 200 OK |
| Usuario autenticado | 200 OK |
| Listar estudiantes | 200 OK |
| Consultar estudiante por ID | 200 OK |
| Registrar estudiante | 201 Created |
| Listar materias | 200 OK |
| Listar matrículas | 200 OK |
| Credenciales incorrectas | 401 Unauthorized |
| Acceso sin token | 401 Unauthorized |
| Token alterado | 401 Unauthorized |
| Firma inválida | 401 Unauthorized |
| Token expirado | 401 Unauthorized |
| Renovar token | 200 OK |
| Cerrar sesión | 200 OK |
| Token invalidado | 401 Unauthorized |

## Colección Bruno

La carpeta bruno contiene las 15 solicitudes utilizadas
para comprobar la autenticación y seguridad de la API.

El login captura automáticamente el token y lo almacena
en la variable temporal jwt_token.

Las pruebas especiales utilizan las variables:

- jwt_alterado
- jwt_firma_invalida
- jwt_expirado
- jwt_invalidado

Estas variables deben configurarse durante las pruebas
con los tokens correspondientes a cada escenario.

Para comprobar la invalidación, se debe utilizar el
mismo token empleado al cerrar sesión.

Para comprobar la expiración, se puede reducir
temporalmente JWT_TTL y esperar su vencimiento.
Después se debe restaurar el valor original.

La solicitud de renovación está configurada para
utilizar jwt_expirado, siempre que el token permanezca
dentro de la ventana de renovación.

El registro de estudiantes requiere un correo y una
identificación únicos.

## Medidas de seguridad

- Firma criptográfica de los tokens.
- Tiempo de expiración configurable.
- Validación de credenciales.
- Protección de rutas mediante middleware.
- Invalidación mediante blacklist.
- Exclusión del archivo .env del repositorio.
- Exclusión de tokens reales de la colección Bruno.
- Uso de HTTPS obligatorio en producción.

Las pruebas mediante HTTP se realizan exclusivamente
en el entorno local de desarrollo.

## Rama de desarrollo

feature/jwt

## Actividad académica

Universidad Técnica Nacional
Ingeniería en Tecnologías de Información
Actividad 03 - Autenticación de APIs con Laravel 13