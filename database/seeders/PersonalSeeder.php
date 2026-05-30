<?php

namespace Database\Seeders;

use App\Models\Personal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PersonalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sql = file_get_contents(database_path('sql/personal.sql'));
        if ($sql === false) {
            throw new \Exception('No se pudo leer el archivo SQL de personal');
        }
        DB::unprepared($sql);
        $this->command->info('Personal seeded successfully.');

        // Creamos un personal Administrador
        Personal::create([
            'ci'=> '00000000',
            'nombres' => 'Administrador',
            'apell_paterno' => 'Test',
            'apell_materno' => '',
            'carga_horaria' => 0,
            'rol_id' => 1,
        ]);
        // Creamos un personal Director
        Personal::create([
            'ci'=> '00000001',
            'nombres' => 'Director',
            'apell_paterno' => 'Test',
            'apell_materno' => '',
            'carga_horaria' => 0,
            'rol_id' => 2,
        ]);
        // Creamos un personal Docente
        Personal::create([
            'ci'=> '00000002',
            'nombres' => 'Docente',
            'apell_paterno' => 'Test',
            'apell_materno' => '',
            'carga_horaria' => 0,
            'rol_id' => 3,
        ]);

        /* Creamos un personal Secretaria
        Personal::create([
            'ci'=> '00000003',
            'nombres' => 'Secretaria',
            'apell_paterno' => 'Test',
            'apell_materno' => '',
            'carga_horaria' => 0,
            'rol_id' => 4,
        ]);
        // Creamos un personal Regente
        Personal::create([
            'ci'=> '00000004',
            'nombres' => 'Regente',
            'apell_paterno' => 'Test',
            'apell_materno' => '',
            'carga_horaria' => 0,
            'rol_id' => 5,
        ]);
        // Creamos un personal Docente computacion
        Personal::create([
            'ci'=> '00000005',
            'nombres' => 'Docente Computacion',
            'apell_paterno' => 'Test',
            'apell_materno' => '',
            'carga_horaria' => 0,
            'rol_id' => 6,
        ]);
         // Creamos un personal Trabajador Social
        Personal::create([
            'ci'=> '00000006',
            'nombres' => 'Trabajador Social',
            'apell_paterno' => 'Test',
            'apell_materno' => '',
            'carga_horaria' => 0,
            'rol_id' => 7,
        ]);*/
    }
}
