<?php

namespace Database\Factories;

use App\Models\Materia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Materia>
 */
class MateriaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'codigo' => fake()->unique()->bothify('MAT-###'),
            'nombre' => ucfirst(fake()->unique()->words(2, true)),
            'creditos' => fake()->numberBetween(2, 5),
        ];
    }
}
