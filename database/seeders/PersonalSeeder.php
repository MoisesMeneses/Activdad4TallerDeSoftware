<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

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
    }
}
