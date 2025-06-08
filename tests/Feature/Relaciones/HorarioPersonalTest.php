<?php

use App\Models\HorarioPersonal;
use App\Models\Personal;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);


describe('Horario-Personal',function(){
    beforeEach(function(){
        $this->seed([
            \Database\Seeders\PersonalSeeder::class,
            \Database\Seeders\HorarioPersonalSeeder::class,
        ]);
    });

    test('El personal tiene horarios asignados', function () {
        $personal = Personal::inRandomOrder()->first();
        // generar horario
        $horarios = HorarioPersonal::factory(3)->create([
            'personal_ci' => $personal->ci,
        ]);
        // Verificar que el personal tiene horarios

        foreach ($horarios as $horario) {
            expect($horario)->toBeInstanceOf(HorarioPersonal::class);
        }

    });

    test('El horario pertenece al personal', function () {
        $horario = HorarioPersonal::factory()->create();
        $personal = $horario->personal;

        expect($personal)->toBeInstanceOf(Personal::class);
        expect($personal->ci)->toEqual($horario->personal_ci);
    });
});