<?php

namespace Database\Seeders;

use App\Models\Estudiante;
use App\Models\Materia;
use App\Models\Matricula;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario de prueba (datos ficticios). El cast "hashed" del modelo
        // guarda la contrasena con hash, nunca en texto plano.
        User::updateOrCreate(
            ['email' => 'estudiante@correo.com'],
            ['name' => 'Usuario Prueba', 'password' => '12345678']
        );

        $estudiantes = Estudiante::factory(5)->create();
        $materias = Materia::factory(4)->create();

        foreach ($estudiantes as $estudiante) {
            foreach ($materias->random(2) as $materia) {
                Matricula::create([
                    'estudiante_id' => $estudiante->id,
                    'materia_id' => $materia->id,
                    'periodo' => '2026-II',
                    'fecha_matricula' => now()->toDateString(),
                ]);
            }
        }
    }
}