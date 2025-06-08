<?php

namespace Database\Seeders;

use App\Models\HorarioPersonal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HorarioPersonalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sembrar horarios de personal
        HorarioPersonal::factory()
            ->count(10)
            ->create();
    }
}
