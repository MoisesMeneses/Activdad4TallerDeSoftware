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
            ['id'=> 1, 'nombre' => 'administrador', 'descripcion' => 'Rol con acceso total al sistema'],
            ['id'=> 2, 'nombre' => 'director', 'descripcion' => 'Rol para gestionar la institución y personal'],
            ['id'=> 3, 'nombre' => 'docente', 'descripcion' => 'Rol para gestionar materias y cursos'],
            ['id'=> 4, 'nombre' => 'secretaria', 'descripcion' => 'Rol para gestionar inscripciones y registros'],
        ];

        foreach ($roles as $role) {
            Rol::create($role);
        }
    }
}
