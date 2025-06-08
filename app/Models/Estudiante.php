<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    use HasFactory;

    protected $fillable = [
        'ci',
        'nombre',
        'apell_paterno',
        'apell_materno',
        'nombre_tutor',
        'telefono_tutor',
        'curso_id',
    ];
    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
