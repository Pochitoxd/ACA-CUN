<?php

use App\Http\Controllers\HealthController;
use App\Http\Middleware\CabecerasSeguras;
use App\Http\Middleware\RegistrarSolicitud;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        // Fuera del grupo "web": debe responder aunque falle la base de datos
        then: fn () => Route::get('/health', HealthController::class)->name('health'),
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(CabecerasSeguras::class);
        $middleware->web(append: RegistrarSolicitud::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
