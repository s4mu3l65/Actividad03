# Columna "Basic Auth" para la tabla comparativa (sección 12)

Basada en la implementación del Proyecto 5 (`api-academica-basic`).

| Criterio | Basic Auth |
|---|---|
| ¿Qué identidad verifica? | A una **persona usuaria** registrada en la tabla `users`, identificada por correo y contraseña. |
| ¿Cómo se presenta la credencial? | Encabezado `Authorization: Basic base64(correo:contraseña)` en **cada** solicitud. |
| ¿Dónde se valida? | En el middleware propio `BasicAuthApi`, en cada petición, comparando con `Hash::check` contra el hash de la base de datos. |
| ¿Cómo se controla la expiración? | No hay expiración: la credencial sirve mientras no cambie la contraseña del usuario. |
| ¿Cómo se revoca o desactiva? | Cambiando la contraseña o eliminando/desactivando al usuario. No existe revocación por sesión o dispositivo. |
| ¿Requiere almacenamiento de credenciales? | Sí: usuarios con contraseña hasheada en `users`. No usa tabla de tokens ni sesiones. |
| ¿Qué tipo de consumidor lo utiliza? | Pruebas, scripts, herramientas internas o integraciones simples en entornos controlados bajo HTTPS. |
| Ventajas | Estándar HTTP (RFC 7617/9110); muy simple; sin estado ni tablas adicionales; sin dependencias externas; fácil de probar con curl o Bruno. |
| Limitaciones | Base64 no es cifrado y exige HTTPS; credenciales reales en cada solicitud; sin expiración, scopes ni revocación individual; verificación de hash en cada petición; vulnerable a fuerza bruta sin rate limiting. |
| Escenario recomendado | Entornos de prueba o herramientas internas detrás de HTTPS. No recomendado para apps móviles ni terceros públicos (preferir Sanctum, JWT u OAuth 2.0). |
