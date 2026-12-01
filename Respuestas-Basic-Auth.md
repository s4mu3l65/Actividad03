# Proyecto 5: HTTP Basic Authentication - Respuestas de análisis

## Pregunta 7. ¿Por qué HTTP Basic requiere HTTPS?

HTTP Basic envía en el encabezado `Authorization` el texto `usuario:contraseña` codificado en Base64. Base64 es una **codificación reversible, no un cifrado**: no hay clave ni secreto, cualquiera puede decodificarlo.

En el proyecto `api-academica-basic` se comprobó así: el encabezado `Authorization: Basic ZXN0dWRpYW50ZUBjb3JyZW8uY29tOjEyMzQ1Njc4` se decodifica directamente a `estudiante@correo.com:12345678`.

Razones por las que HTTPS es obligatorio:

1. **Interceptación:** sin TLS, cualquier equipo en la ruta de red (Wi-Fi público, proxy, router comprometido) lee la contraseña en texto claro.
2. **Credenciales en cada solicitud:** no existe un token temporal. Se envían las credenciales reales en todas las peticiones, por lo que hay más oportunidades de captura.
3. **Reutilización:** quien captura el encabezado puede repetirlo indefinidamente hasta que se cambie la contraseña. No hay expiración ni revocación individual como en Sanctum, JWT u OAuth.
4. **Mismo secreto en todos lados:** si el usuario reutiliza la contraseña, el compromiso se extiende a otros sistemas.

Con HTTPS, el encabezado viaja dentro del canal cifrado por TLS. Además: no colocar credenciales en la URL, no registrar el encabezado `Authorization` en logs y almacenar contraseñas con hash (`Hash::make`/bcrypt).

## Pregunta 10. ¿Es recomendable habilitar los cinco mecanismos para todas las rutas de una misma API?

**No.** Riesgos:

- **Superficie de ataque:** la API queda tan débil como el mecanismo más débil habilitado. Si Basic y un token están ambos activos en una ruta, un atacante usa el camino más fácil (por ejemplo, fuerza bruta contra Basic).
- **Identidades distintas mezcladas:** Basic y Sanctum identifican personas; API Key identifica una aplicación; Passport con Client Credentials identifica un cliente, no un usuario. Tratarlos como equivalentes rompe la autorización.
- **Conflictos técnicos:** guards, middleware y traits que se pisan (por ejemplo, el trait `HasApiTokens` de Sanctum y el de Passport pertenecen a paquetes distintos).
- **Revocación y auditoría inconsistentes:** cada mecanismo se revoca de forma diferente (borrar token, blacklist, desactivar clave, cambiar contraseña), lo que complica responder ante un incidente.
- **Rate limiting y monitoreo más difíciles:** hay que limitar por usuario, por clave y por cliente a la vez.
- **Mantenimiento:** más código, más pruebas y más configuración errónea posible.

Criterios de diseño recomendados:

1. Elegir el mecanismo según el **tipo de consumidor** (app móvil propia, sistema institucional, terceros).
2. Aplicar **mínimo privilegio** (scopes, roles) y separar autenticación de autorización.
3. Si deben convivir, **separar por grupos de rutas o prefijos** con un middleware claro por grupo, no combinarlos en la misma ruta.
4. Exigir HTTPS en todos y limitar Basic a pruebas o escenarios controlados.
5. Definir expiración, revocación, rate limiting y registro de accesos para cada mecanismo.

Por eso el taller usa cinco proyectos independientes: cada mecanismo se implementa, prueba y compara sin interferencias.
