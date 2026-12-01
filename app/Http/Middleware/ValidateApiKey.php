<?php

namespace App\Http\Middleware;

use App\Models\ApiClient;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

/**
 * Valida la API Key enviada en el encabezado X-API-Key.
 *
 * - Sin encabezado, clave inexistente o clave desactivada -> 401.
 * - Más de MAX_ATTEMPTS solicitudes por minuto del mismo consumidor -> 429.
 * - Nunca se registra la clave en logs ni en la base de datos.
 */
class ValidateApiKey
{
    private const HEADER = 'X-API-Key';
    private const MAX_ATTEMPTS = 60; // solicitudes por minuto por consumidor

    public function handle(Request $request, Closure $next): Response
    {
        $plainKey = $request->header(self::HEADER);

        if (! $plainKey) {
            return $this->unauthorized('Falta el encabezado '.self::HEADER.'.', $request);
        }

        $client = ApiClient::findByPlainKey($plainKey);

        if (! $client || ! $client->activa) {
            return $this->unauthorized('API Key inválida o desactivada.', $request);
        }

        // Rate limiting por consumidor (no por IP): una aplicación no consume la cuota de otra.
        $limiterKey = 'api-client:'.$client->id;

        if (RateLimiter::tooManyAttempts($limiterKey, self::MAX_ATTEMPTS)) {
            return response()->json([
                'message' => 'Demasiadas solicitudes. Intente de nuevo más tarde.',
            ], 429)->header('Retry-After', (string) RateLimiter::availableIn($limiterKey));
        }

        RateLimiter::hit($limiterKey, 60);

        // Disponible para controladores que necesiten saber qué aplicación llama.
        $request->attributes->set('api_client', $client);

        $response = $next($request);

        $this->logUsage($client, $request, $response->getStatusCode());

        return $response;
    }

    private function unauthorized(string $message, Request $request): Response
    {
        // Se registra el intento sin incluir la clave recibida.
        Log::warning('API Key rechazada', [
            'ip' => $request->ip(),
            'path' => $request->path(),
        ]);

        return response()->json(['message' => $message], 401);
    }

    private function logUsage(ApiClient $client, Request $request, int $status): void
    {
        DB::table('api_usage_logs')->insert([
            'api_client_id' => $client->id,
            'method' => $request->method(),
            'path' => '/'.$request->path(),
            'status' => $status,
            'ip' => $request->ip(),
            'created_at' => now(),
        ]);

        $client->forceFill(['last_used_at' => now()])->save();
    }
}
