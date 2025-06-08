<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Personal>
 */
class PersonalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ci' => $this->faker->unique()->numerify('########'),
            'nombres' => $this->faker->firstName(),
            'apell_paterno' => $this->faker->lastName(),
            'apell_materno' => $this->faker->lastName(),
            // Carga horario en minutos, debe ir en intervalos de 30 minutos (.5 hora)
            'carga_horaria' => $this->faker->numberBetween(1, 4) * 30,
        ];
    }
}
