<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Laravel\Passport\AccessToken;
use Laravel\Passport\Client;
use League\OAuth2\Server\ResourceServer;
use Symfony\Bridge\PsrHttpMessage\Factory\PsrHttpFactory;

class AuthController extends Controller
{
    /**
     * Obtener el token autenticado.
     */
    private function obtenerToken(Request $request): AccessToken
    {
        $psrRequest = (new PsrHttpFactory)->createRequest($request);

        $psrRequest = app(ResourceServer::class)
            ->validateAuthenticatedRequest($psrRequest);

        return AccessToken::fromPsrRequest($psrRequest);
    }

    /**
     * Identificar al cliente OAuth autenticado.
     */
    public function me(Request $request): JsonResponse
    {
        $token = $this->obtenerToken($request);

        $client = Client::find($token->oauth_client_id);

        if (!$client || $client->revoked) {
            return response()->json([
                'message' => 'Cliente OAuth no autorizado.',
            ], 401);
        }

        return response()->json([
            'data' => [
                'client_id' => $client->id,
                'name' => $client->name,
                'grant_type' => 'client_credentials',
                'scopes' => $token->oauth_scopes,
            ],
        ], 200);
    }

    /**
     * Revocar el token de acceso actual.
     */
    public function logout(Request $request): JsonResponse
    {
        $token = $this->obtenerToken($request);

        $token->revoke();

        return response()->json([
            'message' => 'Token revocado correctamente.',
        ], 200);
    }
}
