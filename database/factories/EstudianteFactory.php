<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Estudiante>
 */
class EstudianteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ci' => $this->faker->unique()->numerify('##########'),
            'nombres' => $this->faker->name(),
            'apell_paterno' => $this->faker->lastName(),
            'apell_materno' => $this->faker->lastName(),
            'nombre_tutor' => $this->faker->name(),
            'telefono_tutor' => $this->faker->phoneNumber(),
            // Seleccionar un curso aleatorio existente
            'curso_id' => \App\Models\Curso::inRandomOrder()->first()->id
        ];
    }
}
