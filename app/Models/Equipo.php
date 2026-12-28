<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    protected $fillable = [
        'serial',
        'marca',
        'modelo',
        'usuario',
        'area',
        'hostname',
        'ip',
        'estado'
    ];
}
