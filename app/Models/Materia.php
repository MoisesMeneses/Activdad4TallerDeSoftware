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

    // sin timestamps
    public $timestamps = false;

    // Relacion con cursos a traves de la tabla pivot CursoMateria
    public function cursos(): BelongsToMany
    {
        return $this->belongsToMany(Curso::class, 'curso_materia_horarios')
            ->using(pivot\CursoMateriaHorario::class);
    }

    public function horarios(): HasMany
    {
        return $this->hasMany(pivot\CursoMateriaHorario::class);
    }
}
