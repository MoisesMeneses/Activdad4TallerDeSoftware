<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsistenciaDocente extends Model
{
    use HasFactory;

    protected $fillable = [
        'hora_ingreso',
        'hora_salida',
        'minutos_atraso',
        'abandono',
        'id_personal',
        'fecha'
    ];

    public function personal()
    {
        return $this->belongsTo(Personal::class, 'id_personal', 'ci');
    }
}