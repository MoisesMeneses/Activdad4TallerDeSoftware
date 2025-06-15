<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rol extends \Spatie\Permission\Models\Role
{
    use HasFactory;

    public function getNombreAttribute()
    {
        // Valores a convertir
        $valores = [
            'admin' => 'Administrador',
            'director' => 'Director(a)',
            'docente' => 'Docente',
            'secretaria' => 'Secretaria',
            'docente computacion' => 'Docente de Computación',
            'trabajador social' => 'Trabajador(a) Social',
            'regente' => 'Regente',
            'sin rol' => 'Sin cargo',
        ];
        // Retornar de acuerdo al valor
        return $valores[$this->name] ?? $this->name;
    }

    // Relacion con usuarios
    public function usuarios()
    {
        return $this->belongsToMany(User::class, 'model_has_roles', 'role_id', 'model_id');
    }
}
