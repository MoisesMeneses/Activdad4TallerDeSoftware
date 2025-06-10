<?php

namespace Database\Factories;

use App\Models\Personal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HorarioPersonal>
 */
class HorarioPersonalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Personal ci, debe ser del Modelo Personal
            'personal_ci' => Personal::factory(),
            'dia_semana' => $this->faker->numberBetween(1, 7), // 1: lunes, 2: martes, ..., 7: domingo
            // La hora de inicio debe ir en intervalos de 30 minutos
            'hora_inicio' => $this->faker->time('H:i', '08:00'), // Hora de inicio entre 08:00 y 17:30
            'hora_fin' => $this->faker->time('H:i', '17:30'), // Hora de fin entre 08:30 y 18:00
            'libre' => $this->faker->boolean(50), // 50% de probabilidad de ser libre
        ];
    }
}
