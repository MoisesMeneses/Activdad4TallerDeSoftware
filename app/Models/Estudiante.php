<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Estudiante extends Model
{
    use HasFactory;

    protected $fillable = [
        'ci',
        'nombres',
        'apell_paterno',
        'apell_materno',
        'nombre_tutor',
        'telefono_tutor',
        'num_atrasos',
        'curso_id',
    ];
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $appends = [
        'nombre_curso',
    ];

    // Relacion con curso
    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class);
    }

    public function notas()
    {
        return $this->hasMany(Nota::class);
    }

    // Asignaturas del estudiante
    public function asignaturas()
    {
        return $this->curso->asignaturas;
    }



    public function getNombreCursoAttribute()
    {
        return $this->curso->nombre;
    }

    public function getNombreCompletoAttribute()
    {
        return "{$this->nombres} {$this->apell_paterno} {$this->apell_materno}";
    }

   

    // Obtener los horarios a travez Estudiante->AsignacionCursoMateria->Horario
}
