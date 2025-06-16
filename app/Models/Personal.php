<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Personal extends Model
{
    use HasFactory;

    protected $table = 'personal';
    protected $primaryKey = 'ci';
    public $incrementing = false; 
    protected $keyType = 'string'; 
    protected $fillable = [
        'ci',
        'nombres',
        'apell_paterno',
        'apell_materno',
        'carga_horaria',
        'rol_id',
    ];

    public function horarios(): HasMany
    {
        return $this->hasMany(HorarioPersonal::class);
    }

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id', 'id');
    }

    // Recuperar el usuario asociado al personal
    public function usuario(): HasOne
    {
        return $this->hasOne(User::class, 'personal_ci', 'ci');
    }


   public function materias()
    {
        return $this->belongsToMany(Materia::class, 'materia_personal', 'ci_personal', 'id_materia');
    }

    public function getNombreCompletoAttribute(): string
    {
        return $this->nombres . ' ' . $this->apell_paterno . ' ' . $this->apell_materno;
    }
}
