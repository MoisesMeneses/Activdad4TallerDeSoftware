<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    use HasFactory;
    protected $table = 'inventario';
    protected $fillable = [
        'nombre',
        'proveedor',
        'cantidad',
        'descripcion',
        'ambiente_id',
    ];

    // Relacion con Ambiente
    public function ambiente()
    {
        return $this->belongsTo(Ambiente::class);
    }
}
