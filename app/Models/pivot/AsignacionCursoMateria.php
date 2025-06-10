<?php

namespace App\Models\pivot;

use Illuminate\Database\Eloquent\Relations\Pivot;

class AsignacionCursoMateria extends Pivot
{
    protected $table = 'asignacion_curso_materia';
    // Mostrar dia_semana como literal en lugar de numero
}
