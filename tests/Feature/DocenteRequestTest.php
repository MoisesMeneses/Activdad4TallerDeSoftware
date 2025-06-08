<?php

use App\Http\Requests\StoreDocenteRequest;
use App\Models\Docente;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

$docente_base = [
    'ci' => '123456',
    'nombres' => 'Juan',
    'apell_pat' => 'Perez',
    'apell_mat' => 'Gomez',
    'carga_horaria' => 20,
];


it('Falla si el CI es invalido', function ($ci) use ($docente_base) {
    $data = array_merge($docente_base, ['ci' => $ci]);
    $request = new StoreDocenteRequest();
    $validator = Validator::make($data, $request->rules());
    $this->assertTrue($validator->fails());
})->with([
    '', //vacio
    '12A23', // con letras en medio
    '1234567@', // con simbolos
    '1234 56', // con espacios
]);

it('Falla si el CI ya existe', function () use ($docente_base) {
    Docente::create($docente_base);
    $request = new StoreDocenteRequest();
    $validator = Validator::make($docente_base, $request->rules());
    $this->assertTrue($validator->fails());
});

it('Falla si el nombre es invalido', function ($nombres) use ($docente_base) {
    $data = array_merge($docente_base, ['nombres' => $nombres]);
    $request = new StoreDocenteRequest();
    $validator = Validator::make($data, $request->rules());
    $this->assertTrue($validator->fails());
})->with([
    '', //vacio
    '123456', // solo numeros
    'Juan@', // con simbolos
]);