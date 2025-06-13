<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MateriaPersonal extends Model
{
    use HasFactory;

    protected $table = 'materia_personal';
    protected $fillable = ['ci_personal', 'id_materia'];

    public function docente()
    {
        return $this->belongsTo(Personal::class, 'ci_personal', 'ci');
    }

    public function materia()
    {
        return $this->belongsTo(Materia::class, 'id_materia', 'id');
    }
}