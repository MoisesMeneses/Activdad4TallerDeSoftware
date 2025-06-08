<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Personal extends Model
{
    use HasFactory;

    protected $table = 'personal'; // Nombre de la tabla
    protected $primaryKey = 'ci';  // Clave primaria
    public $incrementing = false; // No es autoincremental
    protected $keyType = 'string'; // Tipo de clave primaria
    protected $fillable = [
        'ci',
        'nombres',
        'apell_paterno',
        'apell_materno',
        'carga_horaria',
    ];

    // Relacion con los horarios del personal
    public function horarios(): HasMany
    {
        return $this->hasMany(HorarioPersonal::class);
    }
}
