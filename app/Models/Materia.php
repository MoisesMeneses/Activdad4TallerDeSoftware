<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Materia extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre',
        'carga_horaria',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'pivot',
    ];
    public $timestamps = false;

    // Relacion con cursos a traves de la tabla pivot CursoMateria
    public function cursos(): BelongsToMany
    {
        return $this->belongsToMany(Curso::class, 'asignacion_curso_materia')
            ->using(pivot\AsignacionCursoMateria::class);
    }

    public function horarios(): BelongsToMany
    {
        return $this->belongsToMany(Horario::class, 'asignacion_curso_materia', 'materia_id', 'asignatura_id')
            ->using(pivot\AsignacionCursoMateria::class);
    }

    public function docentes()
    {
        return $this->belongsToMany(Personal::class, 'materia_personal', 'id_materia', 'ci_personal');
    }
}
