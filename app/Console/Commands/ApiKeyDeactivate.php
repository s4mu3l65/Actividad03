<?php

namespace App\Console\Commands;

use App\Models\ApiClient;
use Illuminate\Console\Command;

class ApiKeyDeactivate extends Command
{
    protected $signature = 'apikey:deactivate {id : ID del consumidor}';

    protected $description = 'Desactiva la API Key de un consumidor';

    public function handle(): int
    {
        $client = ApiClient::find($this->argument('id'));

        if (! $client) {
            $this->error('No existe un consumidor con ese ID.');

            return self::FAILURE;
        }

        $client->deactivate();
        $this->info("API Key de '{$client->nombre}' desactivada.");

        return self::SUCCESS;
    }
}
