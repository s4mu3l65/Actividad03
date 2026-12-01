<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // POST /api/login  (ruta pública)
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        // Mismo mensaje si el correo no existe o la contraseña es incorrecta:
        // así no se revela qué correos están registrados.
        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'Credenciales incorrectas',
            ], 401);
        }

        // Sanctum guarda un hash SHA-256 del token; el texto plano solo se ve aquí.
        $token = $user->createToken('api-estudiantes')->plainTextToken;

        return response()->json([
            'message' => 'Autenticación exitosa',
            'user' => $user,
            'token' => $token,
        ]);
    }

    // GET /api/me  (protegida)
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $request->user(),
        ]);
    }

    // POST /api/logout  (protegida): revoca solo el token con el que se hizo la solicitud
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Sesión cerrada correctamente',
        ]);
    }
}
