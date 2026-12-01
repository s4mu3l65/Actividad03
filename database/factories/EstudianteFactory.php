<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EstudianteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => fake()->firstName(),
            'apellidos' => fake()->lastName().' '.fake()->lastName(),
            'correo' => fake()->unique()->safeEmail(),
            'identificacion' => fake()->unique()->numerify('#-####-####'),
            'fecha_nacimiento' => fake()->date('Y-m-d', '2006-01-01'),
        ];
    }
}