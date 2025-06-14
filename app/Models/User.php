<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'usuarios';
    protected $fillable = [
        'email',
        'password',
        'personal_ci',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'created_at',
        'updated_at',
    ];

    protected $appends = ['rol', 'nombre_completo'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function personal()
    {
        return $this->belongsTo(Personal::class, 'personal_ci', 'ci');
    }

    public function getNombreCompletoAttribute(): string
    {
        if ($this->personal) {
            return $this->personal->nombres . ' ' . $this->personal->apell_materno . ' ' . $this->personal->apell_paterno;
        }
        return '';
    }

    public function getRolAttribute(): string
    {

        if ($this->roles->isEmpty()) {
            return 'no rol';
        }
        return $this->roles->first()->name;

    }

    // Retornar solo rol sin convertir
    public function getRolNombreAttribute(): string
    {

        $roles_nombre = [
            'admin' => 'Administrador',
            'director' => 'Director',
            'secretaria' => 'Secretaria(o)',
            'docente' => 'Docente',
            'docente computacion' => 'Docente de Computación',
            'regente' => 'Regente',
            'trabajador social' => 'Trabajador Social',
        ];
        if ($this->roles->isEmpty()) {
            return 'Sin Rol';
        }
        $rol = $this->roles->first()->name;
        return $roles_nombre[$rol] ?? $rol;
    }
}
