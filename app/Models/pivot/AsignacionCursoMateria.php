<?php

namespace App\Models\pivot;

use App\Models\Horario;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class AsignacionCursoMateria extends Pivot
{
    protected $table = 'asignacion_curso_materia';
    // Mostrar dia_semana como literal en lugar de numero

    protected $appends = [
        //'materia_nombre',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'materia'
    ];
    // Relacion con Horario
    public function horarios(){
        return $this->hasMany(Horario::class, 'asignatura_id')
            ->orderBy('dia_semana')
            ->orderBy('hora_inicio');
    }

    // Pertenece a una materia
    public function materia()
    {
        return $this->belongsTo(\App\Models\Materia::class, 'materia_id');
    }

    // Una asignatura pertenece a un curso
    public function curso()
    {
        return $this->belongsTo(\App\Models\Curso::class);
    }

    // Relacion con Notas
    public function notas()
    {
        return $this->hasMany(\App\Models\Nota::class, 'asignatura_id');
    }



    // Relacion con Docente
    // Un docente puede tener varias asignaciones de curso materia
    // Una asignacion de curso materia pertenece a un docente
    public function docente()
    {
        return $this->belongsTo(\App\Models\Personal::class, 'docente_ci', 'ci');
    }
}
