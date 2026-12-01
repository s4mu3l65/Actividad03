<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MateriaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'codigo' => 'ITI-'.fake()->unique()->numerify('###'),
            'nombre' => ucfirst(fake()->words(3, true)),
            'creditos' => fake()->numberBetween(2, 4),
        ];
    }
}