<?php

use App\Models\Curso;
use App\Models\Materia;
use Database\Seeders\AsignacionCursoMateriaSeeder;
use Database\Seeders\CursoSeeder;
use Database\Seeders\MateriaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);


describe('Curso-Materia', function () {
    beforeEach(function () {
        $this->seed(CursoSeeder::class);
        $this->seed(MateriaSeeder::class);
        $this->seed(AsignacionCursoMateriaSeeder::class);
    });

    test('Curso tiene muchas materias', function () {
        $curso = Curso::inRandomOrder()->first();
        $materias = $curso->materias;
        $materia_ids = [];
        foreach ($materias as $materia) {
            expect($materia)->toBeInstanceOf(Materia::class);
            // Verificar que la materia no este en $materia_ids
            expect($materia_ids)->not->toContain($materia->id);
            $materia_ids[] = $materia->id;
        }
    });

    test('Materia tiene muchos cursos', function () {
        $materia = Materia::inRandomOrder()->first();
        $cursos = $materia->cursos;
        $curso_ids = [];
        foreach ($cursos as $curso) {
            expect($curso)->toBeInstanceOf(Curso::class);
            // Verificar que el curso no este en $curso_ids
            expect($curso_ids)->not->toContain($curso->id);
            $curso_ids[] = $curso->id;
        }
    });

});