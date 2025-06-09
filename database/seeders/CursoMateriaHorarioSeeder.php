<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CursoMateriaHorarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sql = file_get_contents(database_path('sql/curso_materia_horarios.sql'));
        if ($sql === false) {
            throw new \Exception('No se pudo leer el archivo curso_materia.sql');
        }
        DB::unprepared($sql);
        $this->command->info('CURSO_MATERIA creadas exitosamente.');
    }
}
