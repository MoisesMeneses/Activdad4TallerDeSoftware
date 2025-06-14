<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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
    ];

    public function horarios(): HasMany
    {
        return $this->hasMany(HorarioPersonal::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Rol::class,
            'model_has_roles',
            'model_id',
            'role_id',
        );
    }

    // Recuperar el usuario asociado al personal
    public function usuario(): HasOne
    {
        return $this->hasOne(User::class, 'personal_ci', 'ci');
    }

    // Obtener el rol del personal
    public function getRolAttribute(): string
    {
        $roles_nombre = [
            'admin' => 'Administrador',
            'director' => 'Director',
            'secretaria' => 'Secretaria(o)',
            'docente' => 'Docente',
            'docente computacion' => 'Docente de Computación',
            'regente' => 'Regente',
        ];
        if (!$this->usuario) {
            return 'Sin Usuario';
        }
        $roles = $this->usuario->roles;
        if ($roles->isEmpty()) {
            return 'Sin Rol';
        }
        return $roles_nombre[$roles->first()->name] ?? $roles->first()->name;
    }

   public function materias()
    {
        return $this->belongsToMany(Materia::class, 'materia_personal', 'ci_personal', 'id_materia');
    }
}
