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

    // Relacion con roles con spatie/laravel-permission
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            \Spatie\Permission\Models\Role::class,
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
            'docente' => 'Docente',
            'director' => 'Director',
            'secretaria' => 'Secretaria(o)',
            'regente' => 'Regente',
        ];
        // Si no tiene usuario, retornar 'Sin rol'
        if (!$this->usuario) {
            return 'Docente';
        }
        // Si tiene usuario, retornar el primer rol asociado
        $roles = $this->usuario->roles;
        if ($roles->isEmpty()) {
            return 'Docentes';
        }
        return $roles_nombre[$roles->first()->name] ?? $roles->first()->name;
    }
}
