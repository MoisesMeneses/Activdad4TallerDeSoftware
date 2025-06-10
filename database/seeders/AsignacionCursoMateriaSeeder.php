<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AsignacionCursoMateriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sql = file_get_contents(database_path('sql/asignacion_curso_materia.sql'));
        if ($sql === false) {
            throw new \Exception('No se pudo leer el archivo asignacion_curso_materia.sql');
        }
        DB::unprepared($sql);
        $this->command->info('CURSO_MATERIA creadas exitosamente.');
    }
}
