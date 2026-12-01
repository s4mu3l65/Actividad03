<?php

namespace App\Console\Commands;

use App\Models\ApiClient;
use Illuminate\Console\Command;

class ApiKeyCreate extends Command
{
    protected $signature = 'apikey:create {nombre : Nombre de la aplicación consumidora}';

    protected $description = 'Registra una aplicación consumidora y genera su API Key (se muestra una sola vez)';

    public function handle(): int
    {
        [$client, $plainKey] = ApiClient::generate($this->argument('nombre'));

        $this->info("Consumidor creado: #{$client->id} {$client->nombre}");
        $this->line('API Key (guárdela ahora, no se volverá a mostrar):');
        $this->line($plainKey);

        return self::SUCCESS;
    }
}
