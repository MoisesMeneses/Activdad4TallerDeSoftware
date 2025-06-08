<?php

namespace App\Models;

use App\Models\pivot\CursoMateria;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
        return $this->belongsToMany(Curso::class)
            ->using(CursoMateria::class);
    }
}
