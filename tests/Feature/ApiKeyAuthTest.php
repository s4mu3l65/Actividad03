<?php

namespace Tests\Feature;

use App\Models\ApiClient;
use App\Models\Materia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ApiKeyAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Materia::create(['codigo' => 'ITI-621', 'nombre' => 'Tecnologías y Sistemas Web III', 'creditos' => 4]);
    }

    public function test_materias_con_api_key_valida(): void
    {
        [, $key] = ApiClient::generate('Sistema de Biblioteca');

        $this->getJson('/api/materias', ['X-API-Key' => $key])
            ->assertOk()
            ->assertJsonPath('consumer', 'Sistema de Biblioteca')
            ->assertJsonCount(1, 'data');
    }

    public function test_materias_sin_encabezado_devuelve_401(): void
    {
        $this->getJson('/api/materias')->assertUnauthorized();
    }

    public function test_materias_con_clave_incorrecta_devuelve_401(): void
    {
        $this->getJson('/api/materias', ['X-API-Key' => 'ak_clave-inventada'])->assertUnauthorized();
    }

    public function test_clave_desactivada_deja_de_funcionar(): void
    {
        [$client, $key] = ApiClient::generate('Sistema de Biblioteca');

        $this->getJson('/api/materias', ['X-API-Key' => $key])->assertOk();

        $client->deactivate();

        $this->getJson('/api/materias', ['X-API-Key' => $key])->assertUnauthorized();
    }

    public function test_clave_de_otra_aplicacion_identifica_a_su_propio_consumidor(): void
    {
        [, $keyA] = ApiClient::generate('Sistema de Biblioteca');
        [, $keyB] = ApiClient::generate('Sistema de Tesorería');

        $this->getJson('/api/materias', ['X-API-Key' => $keyA])->assertJsonPath('consumer', 'Sistema de Biblioteca');
        $this->getJson('/api/materias', ['X-API-Key' => $keyB])->assertJsonPath('consumer', 'Sistema de Tesorería');
    }

    public function test_ruta_publica_no_requiere_api_key(): void
    {
        $this->getJson('/api/ping')->assertOk();
    }

    public function test_la_clave_no_se_guarda_en_texto_plano(): void
    {
        [$client, $key] = ApiClient::generate('Sistema de Biblioteca');

        $this->assertNotSame($key, $client->key_hash);
        $this->assertSame(hash('sha256', $key), $client->key_hash);
        $this->assertDatabaseMissing('api_clients', ['key_hash' => $key]);
    }

    public function test_el_uso_se_registra_sin_la_clave(): void
    {
        [$client, $key] = ApiClient::generate('Sistema de Biblioteca');

        $this->getJson('/api/materias', ['X-API-Key' => $key])->assertOk();

        $this->assertDatabaseHas('api_usage_logs', [
            'api_client_id' => $client->id,
            'method' => 'GET',
            'path' => '/api/materias',
            'status' => 200,
        ]);
    }

    public function test_rate_limit_devuelve_429(): void
    {
        [$client, $key] = ApiClient::generate('Sistema de Biblioteca');

        for ($i = 0; $i < 60; $i++) {
            RateLimiter::hit('api-client:'.$client->id, 60);
        }

        $this->getJson('/api/materias', ['X-API-Key' => $key])->assertStatus(429);
    }
}
