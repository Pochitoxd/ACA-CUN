<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/**
 * Agrega cabeceras HTTP que protegen al navegador del usuario.
 */
class CabecerasSeguras
{
    // Alpine.js necesita 'unsafe-eval'; no se permiten scripts escritos en el HTML
    private const CSP = "default-src 'self'; script-src 'self' 'unsafe-eval'; "
        ."style-src 'self' 'unsafe-inline' https://fonts.bunny.net; font-src 'self' https://fonts.bunny.net; "
        ."img-src 'self' data:; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'";

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->add([
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'DENY',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
        ]);

        // Con "npm run dev" los archivos vienen de otro puerto, y la pantalla
        // de error de desarrollo usa scripts en el HTML
        if (! Vite::isRunningHot() && ! (config('app.debug') && $response->isServerError())) {
            $response->headers->set('Content-Security-Policy', self::CSP);
        }

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        header_remove('X-Powered-By');

        return $response;
    }
}
