<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Superhero extends Model
{
    // Esto permite que Laravel guarde los datos de estos campos automáticamente
    protected $fillable = [
        'nombre_real',
        'nombre_superheroe',
        'foto_url',
        'informacion_adicional',
    ];
}
