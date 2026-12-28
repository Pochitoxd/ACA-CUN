<?php

namespace App\Enums;

enum EstadoEquipo: string
{
    case Activo = 'Activo';
    case Mantenimiento = 'Mantenimiento';
    case Bodega = 'Bodega';
    case Baja = 'Baja';
}
