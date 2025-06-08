<?php

use App\Http\Requests\StoreDocenteRequest;
use App\Models\Docente;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);




describe('DocenteRequest', function () {
    $docente_base = [
        'ci' => '123456',
        'nombres' => 'Juan',
        'apell_paterno' => 'Perez',
        'apell_materno' => 'Gomez',
        'carga_horaria' => 20,
    ];
    test('Falla si el CI es invalido', function ($ci) use ($docente_base) {
        $data = array_merge($docente_base, ['ci' => $ci]);
        $request = new StoreDocenteRequest();
        $validator = Validator::make($data, $request->rules());
        expect($validator->fails())->toBeTrue();
    })->with([
                '', //vacio
                '12A23', // con letras en medio
                '1234567@', // con simbolos
                '1234 56', // con espacios
            ]);

    test('Falla si el CI ya existe', function () use ($docente_base) {
        Docente::create($docente_base);
        $request = new StoreDocenteRequest();
        $validator = Validator::make($docente_base, $request->rules());
        $this->assertTrue($validator->fails());
    });

    test('Falla si el nombre es invalido', function ($nombres) use ($docente_base) {
        $data = array_merge($docente_base, ['nombres' => $nombres]);
        $request = new StoreDocenteRequest();
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
    })->with([
                '', //vacio
                '123456', // solo numeros
                'Juan@', // con simbolos
            ]);

    test('Falla si la carga horaria es invalida', function ($carga_horaria) use ($docente_base) {
        $data = array_merge($docente_base, ['carga_horaria' => $carga_horaria]);
        $request = new StoreDocenteRequest();
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
    })->with([
                -1, // negativo
                'abc', // no numerico
                1.5, // decimal
                '20 horas', // con texto
                '', // vacio
            ]);
});

describe('Insersion de Docente', function () {
    test('Inserta un docente valido', function () {
        $docente_data = [
            'ci' => '12345678',
            'nombres' => 'Maria',
            'apell_paterno' => 'Lopez',
            'apell_materno' => 'Martinez',
            'carga_horaria' => 30,
        ];

        $request = new StoreDocenteRequest();
        $validator = Validator::make($docente_data, $request->rules());
        expect($validator->fails())->toBeFalse();

        $docente = Docente::create($docente_data);
        expect($docente)->toBeInstanceOf(Docente::class);
        expect($docente->ci)->toBe('12345678');
    });

    test('No inserta docente con CI duplicado', function () {
        $docente_data = [
            'ci' => '12345678',
            'nombres' => 'Carlos',
            'apell_pat' => 'Gomez',
            'apell_mat' => 'Fernandez',
            'carga_horaria' => 25,
        ];

        Docente::create($docente_data);

        $request = new StoreDocenteRequest();
        $validator = Validator::make($docente_data, $request->rules());
        expect($validator->fails())->toBeTrue();
    });
});