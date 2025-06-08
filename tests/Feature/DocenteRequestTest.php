<?php

use App\Http\Requests\StoreDocenteRequest;
use App\Models\Docente;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

$data = [
    'ci' => '123456',
    'nombres' => 'Juan',
    'apell_pat' => 'Perez',
    'apell_mat' => 'Gomez',
    'carga_horaria' => 20,
];

$wrongData = [
    'ci' => '123456',
    'nombres' => 'Juan',
    'apell_pat' => 'Perez',
    'apell_mat' => 'Gomez',
    'carga_horaria' => -5, // Carga horaria negativa
];

it('Validar el request de docente ', function () use ($data) {
    $request = new StoreDocenteRequest();
    $validator = Validator::make($data, $request->rules());

    expect($validator->passes())->toBeTrue();
});

it('Insertar docente con request valido', function () use ($data) {
    $docente = Docente::create($data);
    expect(Docente::where('ci', $data['ci'])->exists())->toBeTrue();
});

it('Validar el request de docente con datos incorrectos', function () use ($wrongData) {
    $request = new StoreDocenteRequest();
    $validator = Validator::make($wrongData, $request->rules());
    expect($validator->fails())->toBeTrue();
    // Esperar que el error en carga horaria exista, no el mensaje
    expect($validator->errors()->first('carga_horaria'))->not()->toBeEmpty();
});
