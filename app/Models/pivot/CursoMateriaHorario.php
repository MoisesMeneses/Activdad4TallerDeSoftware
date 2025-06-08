<?php

namespace App\Models\pivot;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CursoMateriaHorario extends Pivot
{
    protected $table = 'curso_materia_horarios';
    // Mostrar dia_semana como literal en lugar de numero
    protected $appends = ['dia_semana'];

    // Convertir dia_semana a un nombre legible
    public function getDiaSemanaAttribute($value)
    {
        $dias = [
            0 => 'Lunes',
            1 => 'Martes',
            2 => 'Miércoles',
            3 => 'Jueves',
            4 => 'Viernes',
            5 => 'Sábado',
            6 => 'Domingo',
        ];
        return $dias[$value] ?? null;
    }
}
