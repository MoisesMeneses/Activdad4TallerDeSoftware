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
    use HasApiTokens, HasFactory, Notifiable,HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'usuarios'; // Nombre de la tabla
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

    // añadir atributo rol a los atributos serializados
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

    // Relacion con el modelo Personal
    public function personal(): BelongsTo
    {
        return $this->belongsTo(Personal::class);
    }

    // Obtener el nombre del usuario
    public function getNombreCompletoAttribute(): string
    {
        if($this->personal) {
            return $this->personal->nombres . ' ' . $this->personal->apell_materno . ' ' . $this->personal->apell_paterno;
        }
        return null;
    }

    // Obtener el rol del usuario
    public function getRolAttribute(): string
    {
        $rol = $this->getRoleNames()->first();
        $alias = [
            'admin' => 'Administrador(a)',
            'director' => 'Director(a)',
            'docente' => 'Docente',
        ];
        return $alias[$rol] ?? null;

    }

}
