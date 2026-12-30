<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cierra la creación de cuentas cuando REGISTRO_ABIERTO=false.
 */
class PermitirRegistro
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(config('app.registro_abierto'), 404);

        return $next($request);
    }
}
