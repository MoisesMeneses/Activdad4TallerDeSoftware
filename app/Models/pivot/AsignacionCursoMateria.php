<?php

namespace App\Models\pivot;

use App\Models\Horario;
use Illuminate\Database\Eloquent\Relations\Pivot;

class AsignacionCursoMateria extends Pivot
{
    protected $table = 'asignacion_curso_materia';
    // Mostrar dia_semana como literal en lugar de numero

    // Relacion con Horario
    public function horarios(){
        return $this->hasMany(Horario::class, 'asignatura_id');
    }
}
