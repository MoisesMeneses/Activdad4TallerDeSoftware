<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Curso extends Model
{
    use HasFactory;

    // No tiene timestamps
    public $timestamps = false;
    protected $fillable = [
        'grado',
        'paralelo',
    ];

    protected $appends = [
        'grado_literal',
    ];

    protected $hidden = [
        'grado',
        'pivot',
    ];

    // El grado es un numero entero entre 1 y 6
    // Getter para grado en formato literal
    public function getGradoLiteralAttribute()
    {
        $literales = ['Primero', 'Segundo', 'Tercero', 'Cuarto', 'Quinto', 'Sexto'];
        return $literales[$this->grado - 1] ?? null;
    }

    public function getNombreAttribute()
    {
        return $this->grado_literal . ' ' . $this->paralelo;
    }

    // Relacion con estudiantes
    public function estudiantes(): HasMany
    {
        return $this->hasMany(Estudiante::class);
    }

    // Relacion con materias a traves de la tabla pivot CursoMateria
    public function materias(): BelongsToMany
    {
        return $this->belongsToMany(Materia::class, 'asignacion_curso_materia')
            ->using(pivot\AsignacionCursoMateria::class);
    }

    // Horarios del curso
    public function asignaturas(): HasMany
    {
        return $this->hasMany(pivot\AsignacionCursoMateria::class);
    }

}
