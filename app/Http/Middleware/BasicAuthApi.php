<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

/**
 * HTTP Basic Authentication (RFC 7617 / RFC 9110) para una API sin estado.
 * Lee el encabezado Authorization, decodifica "correo:contrasena" y la
 * verifica contra el hash almacenado. No crea sesion ni token.
 */
class BasicAuthApi
{
    public function handle(Request $request, Closure $next): Response
    {
        // Base64 no es cifrado: en produccion se exige HTTPS.
        if (app()->isProduction() && ! $request->isSecure()) {
            return response()->json(['message' => 'Se requiere HTTPS'], 403);
        }

        $header = $request->header('Authorization');

        if (! $header) {
            return $this->unauthorized('Credenciales ausentes');
        }

        if (stripos($header, 'Basic ') !== 0) {
            return $this->unauthorized('Esquema de autenticacion no soportado');
        }

        $decoded = base64_decode(trim(substr($header, 6)), true);

        if ($decoded === false || ! str_contains($decoded, ':')) {
            return $this->unauthorized('Encabezado Authorization mal formado');
        }

        // Solo se divide en el primer ":" (la contrasena puede contener ":")
        [$email, $password] = explode(':', $decoded, 2);

        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return $this->unauthorized('Credenciales invalidas');
        }

        Auth::setUser($user);
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }

    private function unauthorized(string $message): Response
    {
        return response()->json(['message' => $message], 401, [
            'WWW-Authenticate' => 'Basic realm="API Academica", charset="UTF-8"',
        ]);
    }
}