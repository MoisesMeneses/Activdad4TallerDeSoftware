<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inventario>
 */
class InventarioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->unique()->word(),
            'proveedor' => $this->faker->company(),
            'cantidad' => $this->faker->numberBetween(1, 100),
            'descripcion' => $this->faker->sentence(),
            'ambiente_id' => \App\Models\Ambiente::factory(),
        ];
    }
}
