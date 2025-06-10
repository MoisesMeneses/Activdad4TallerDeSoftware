<?php

namespace App\Models\pivot;

use App\Models\Horario;
use Illuminate\Database\Eloquent\Relations\Pivot;

class AsignacionCursoMateria extends Pivot
{
    protected $table = 'asignacion_curso_materia';
    // Mostrar dia_semana como literal en lugar de numero

    protected $appends = [
        'materia_nombre',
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
        return $this->belongsTo('App\Models\Materia', 'materia_id');
    }

    public function getMateriaNombreAttribute()
    {
        return $this->materia->nombre;
    }

 

}
