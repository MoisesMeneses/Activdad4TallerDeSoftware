<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocenteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sql = file_get_contents(database_path('sql/docentes.sql'));
        if ($sql === false) {
            throw new \Exception('No se pudo leer el archivo SQL de docentes');
        }
        DB::unprepared($sql);
        $this->command->info('Docentes seeded successfully.');}
}
