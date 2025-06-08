<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    use HasFactory;

    // No tiene timestamps
    public $timestamps = false;
    protected $fillable = [
        'grado',
        'paralelo',
    ];
}
