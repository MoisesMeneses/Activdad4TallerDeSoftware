<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HorarioPersonal extends Model
{
    use HasFactory;
    protected $table = 'horario_personal';
    protected $fillable = [
        'personal_ci',
        'dia_semana',
        'hora_inicio',
        'hora_fin',
        'libre',
    ];

    // Relacion con personal
    public function personal(): BelongsTo
    {
        return $this->belongsTo(Personal::class);
    }
}
