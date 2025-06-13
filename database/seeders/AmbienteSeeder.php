<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; 

class AmbienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('ambientes')->insert([
            ['codigo' => 'AUL01', 'nombre' => 'Aula 1', 'descripcion' => ''],
            ['codigo' => 'AUL02', 'nombre' => 'Aula 2', 'descripcion' => ''],
            ['codigo' => 'AUL03', 'nombre' => 'Aula 3', 'descripcion' => ''],
            ['codigo' => 'AUL04', 'nombre' => 'Aula 4', 'descripcion' => ''],
            ['codigo' => 'AUL05', 'nombre' => 'Aula 5', 'descripcion' => ''],
            ['codigo' => 'AUL06', 'nombre' => 'Aula 6', 'descripcion' => ''],
            ['codigo' => 'AUL07', 'nombre' => 'Aula 7', 'descripcion' => ''],
            ['codigo' => 'AUL08', 'nombre' => 'Aula 8', 'descripcion' => ''],
            ['codigo' => 'AUL09', 'nombre' => 'Aula 9', 'descripcion' => ''],
            ['codigo' => 'AUL10', 'nombre' => 'Aula 10', 'descripcion' => ''],
            ['codigo' => 'LAB01', 'nombre' => 'Laboratorio de Química', 'descripcion' => ''],
            ['codigo' => 'COMP01', 'nombre' => 'Laboratorio de Computación', 'descripcion' => ''],
        ]);

    }
}
