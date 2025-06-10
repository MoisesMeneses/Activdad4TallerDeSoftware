<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Nota>
 */
class NotaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Seleccionar un estudiante aleatorio existente
            'estudiante_id' => \App\Models\Estudiante::inRandomOrder()->first()->id,
            // Seleccionar una asignatura aleatoria existente
            'asignatura_id' => \App\Models\pivot\AsignacionCursoMateria::inRandomOrder()->first()->id,
            'puntaje' => $this->faker->numberBetween(0, 100),
            'trimestre' => $this->faker->numberBetween(1, 3),
            'comentario' => $this->faker->optional()->sentence(),
        ];
    }
}
