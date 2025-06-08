<?php

use App\Models\Curso;
use App\Models\Estudiante;
use Database\Seeders\CursoSeeder;
use Database\Seeders\EstudianteSeeder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('Estudiante-Curso',function(){
    beforeEach(function(){
        $this->seed(CursoSeeder::class);
        $this->seed(EstudianteSeeder::class);
    });

    test("Un estudiante puede pertenecer a un curso", function () {
        $estudiante = Estudiante::first();
        $curso = $estudiante->curso;
        expect($curso)->toBeInstanceOf(Curso::class);
        expect($estudiante->curso->id)->toBe($curso->id);
    });

    test("Un curso puede tener varios estudiantes", function () {
        $curso = Curso::first();
        $estudiantes = $curso->estudiantes;
        expect($estudiantes->count())->toBeGreaterThan(0);
        foreach ($estudiantes as $estudiante) {
            expect($estudiante)->toBeInstanceOf(Estudiante::class);
            expect($estudiante->curso_id)->toBe($curso->id);
        }
    });
});