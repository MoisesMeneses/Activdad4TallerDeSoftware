<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    use HasFactory;

    protected $fillable = ['trimestre', 'puntaje', 'estudiante_id', 'asignatura_id', 'comentarios'];
    
    protected $appends =[
        'materia'
    ];
    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'estudiante_id', 'id');
    }

    public function asignatura()
    {
        return $this->belongsTo(pivot\AsignacionCursoMateria::class, 'asignatura_id', 'id');
    }

    // Obtener nombre de materia
    public function getMateriaAttribute()
    {
        return $this->asignatura?->materia?->nombre;
    }
    
}