<?php

namespace Database\Seeders;

use App\Models\ApiClient;
use Illuminate\Database\Seeder;

class ApiClientSeeder extends Seeder
{
    /**
     * Crea dos aplicaciones de prueba. Las claves se imprimen una sola vez en consola;
     * copie cada una a las variables de Postman (api_key y api_key_other).
     */
    public function run(): void
    {
        foreach (['Sistema de Biblioteca', 'Sistema de Tesorería'] as $nombre) {
            if (ApiClient::where('nombre', $nombre)->exists()) {
                $this->command?->warn("'{$nombre}' ya existe; no se genera otra clave.");

                continue;
            }

            [, $plainKey] = ApiClient::generate($nombre);
            $this->command?->info("{$nombre}: {$plainKey}");
        }
    }
}
