<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Deja un registro por solicitud, sin datos personales ni contenido de formularios.
 */
class RegistrarSolicitud
{
    public function handle(Request $request, Closure $next): Response
    {
        $inicio = hrtime(true);

        // El mismo identificador queda en todos los registros de esta solicitud
        Context::add('solicitud_id', (string) Str::uuid());

        $response = $next($request);

        Log::info('solicitud', [
            'metodo' => $request->method(),
            'ruta' => $request->route()?->uri(),
            'estado' => $response->getStatusCode(),
            'duracion_ms' => round((hrtime(true) - $inicio) / 1e6, 1),
            'usuario_id' => $request->user()?->id,
        ]);

        return $response;
    }
}
