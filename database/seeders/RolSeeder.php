<?php

namespace Database\Seeders;

use App\Models\Rol;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['nombre' => 'administrador', 'descripcion' => 'Rol con acceso total al sistema'],
            ['nombre' => 'director', 'descripcion' => 'Rol para gestionar la institución y personal'],
            ['nombre' => 'docente', 'descripcion' => 'Rol para gestionar materias y cursos'],
            ['nombre' => 'secretaria', 'descripcion' => 'Rol para gestionar inscripciones y registros'],
        ];

        foreach ($roles as $role) {
            Rol::create($role);
        }
    }
}
