<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Horario>
 */
class HorarioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'asignatura_id' => \App\Models\pivot\AsignacionCursoMateria::inRandomOrder()->first()->id,
            'dia_semana' => $this->faker->numberBetween(1, 7),
            'hora_inicio' => $this->faker->time(),
            'hora_fin' => $this->faker->time(),
            // Asignar un ambiente aleatorio existente
            'ambiente_id' => \App\Models\Ambiente::inRandomOrder()->first()->id, // Asumiendo que Aula es un modelo relacionado
        ];
    }
}
