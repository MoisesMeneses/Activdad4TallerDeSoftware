<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ambiente extends Model
{
    use HasFactory;

    // Relacion con Inventario
    public function inventarios(): HasMany
    {
        return $this->hasMany(Inventario::class);
    }
}
