<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ApiClient extends Model
{
    protected $fillable = ['nombre', 'key_hash', 'key_prefix', 'activa', 'last_used_at', 'deactivated_at'];

    // Nunca se expone el hash en respuestas JSON.
    protected $hidden = ['key_hash'];

    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
            'last_used_at' => 'datetime',
            'deactivated_at' => 'datetime',
        ];
    }

    /**
     * Crea un consumidor y devuelve la clave en texto plano UNA sola vez.
     *
     * @return array{0: ApiClient, 1: string}
     */
    public static function generate(string $nombre): array
    {
        // 40 caracteres aleatorios criptográficamente seguros (~238 bits de entropía).
        $plainKey = 'ak_'.Str::random(40);

        $client = self::create([
            'nombre' => $nombre,
            'key_hash' => self::hashKey($plainKey),
            'key_prefix' => substr($plainKey, 0, 8),
            'activa' => true,
        ]);

        return [$client, $plainKey];
    }

    /**
     * SHA-256 es suficiente aquí porque la clave es aleatoria y de alta entropía
     * (no es una contraseña elegida por una persona), y permite buscarla por índice.
     */
    public static function hashKey(string $plainKey): string
    {
        return hash('sha256', $plainKey);
    }

    public static function findByPlainKey(string $plainKey): ?self
    {
        return self::where('key_hash', self::hashKey($plainKey))->first();
    }

    public function deactivate(): void
    {
        $this->update(['activa' => false, 'deactivated_at' => now()]);
    }
}
