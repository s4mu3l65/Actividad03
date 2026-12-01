<?php

namespace App\Console\Commands;

use App\Models\ApiClient;
use Illuminate\Console\Command;

class ApiKeyList extends Command
{
    protected $signature = 'apikey:list';

    protected $description = 'Lista los consumidores registrados (solo muestra el prefijo de la clave)';

    public function handle(): int
    {
        $this->table(
            ['ID', 'Nombre', 'Prefijo', 'Activa', 'Último uso', 'Creada'],
            ApiClient::orderBy('id')->get()->map(fn (ApiClient $c) => [
                $c->id,
                $c->nombre,
                $c->key_prefix.'…',
                $c->activa ? 'sí' : 'no',
                $c->last_used_at?->toDateTimeString() ?? '-',
                $c->created_at->toDateTimeString(),
            ])
        );

        return self::SUCCESS;
    }
}
