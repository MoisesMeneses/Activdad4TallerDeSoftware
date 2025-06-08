<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personal extends Model
{
    use HasFactory;

    protected $table = 'personal'; // Nombre de la tabla
    protected $primaryKey = 'ci';  // Clave primaria
    public $incrementing = false; // No es autoincremental
    protected $keyType = 'string'; // Tipo de clave primaria
    protected $fillable = [
        'ci',
        'nombres',
        'apell_paterno',
        'apell_materno',
        'carga_horaria',
    ];
}
