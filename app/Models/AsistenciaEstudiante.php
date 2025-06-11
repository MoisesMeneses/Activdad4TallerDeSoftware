<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsistenciaEstudiante extends Model
{
    use HasFactory;

    protected $table = 'asistencia_estudiantes'; // Nombre correcto de la tabla
    protected $fillable = [
        'id_estudiante',
        'fecha',
        'hora_ingreso',
        'estado',
        'uniforme',
        'motivo',
        'observacion'
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'id_estudiante', 'id');
    }
}