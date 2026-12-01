<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\JWTGuard;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    protected function guard(): JWTGuard
    {
        return auth()->guard('api');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $token = $this->guard()->attempt($credentials);

        if (!$token) {
            return response()->json([
                'message' => 'Credenciales incorrectas'
            ], 401);
        }

        return $this->respondWithToken($token);
    }

    public function me()
    {
        return response()->json(
            $this->guard()->user(),
            200
        );
    }

    public function logout()
    {
        $this->guard()->logout();

        return response()->json([
            'message' => 'Sesion cerrada correctamente'
        ], 200);
    }

    public function refresh()
    {
        try {
            $token = $this->guard()->refresh();

            return $this->respondWithToken($token);

        } catch (JWTException $e) {
            return response()->json([
                'message' => 'Token invalido o no renovable'
            ], 401);
        }
    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $this->guard()->factory()->getTTL() * 60,
        ], 200);
    }
}