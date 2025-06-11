<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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

    // Relacion con roles con spatie/laravel-permission
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(\Spatie\Permission\Models\Role::class);
    }

    // Recuperar el rol admin -> Administrador, docente -> Docente, etc.
    public function getRolAttribute()
    {
        $roles_nombres = [
            'admin' => 'Administrador',
            'director' => 'Director(a)',
            'docente' => 'Docente',
            'secretaria' => 'Secretaria(o)',
        ];
        $rol = $this->roles->first();

        return $roles_nombres[$rol->name] ?? "Docente";
    }
}
