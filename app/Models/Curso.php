<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        'grado_ordinal',
    ];

    protected $hidden = [
        'grado',
    ];

    // El grado es un numero entero entre 1 y 6
    // Getter para grado en formato ordinal
    public function getGradoOrdinalAttribute()
    {
        $ordinales = ['Primero', 'Segundo', 'Tercero', 'Cuarto', 'Quinto', 'Sexto'];
        return $ordinales[$this->grado - 1] ?? null;
    }

    // Relacion con estudiantes
    public function estudiantes(): HasMany
    {
        return $this->hasMany(Estudiante::class);
    }
}
