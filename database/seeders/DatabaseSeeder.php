<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call([
            CursoSeeder::class,
            EstudianteSeeder::class,
            MateriaSeeder::class,
            PersonalSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            AsignacionCursoMateriaSeeder::class,
            NotaSeeder::class,
            AmbienteSeeder::class,
            InventarioSeeder::class,

            
            // Depende de la creacion de inventario->ambiente_id
            HorarioSeeder::class,

        ]);
    }
}
