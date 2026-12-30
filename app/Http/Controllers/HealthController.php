<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthController extends Controller
{
    /**
     * Responde 200 si la aplicación puede usar la base de datos y 503 si no.
     */
    public function __invoke(): JsonResponse
    {
        try {
            DB::select('select 1');
            $baseDeDatos = 'ok';
        } catch (Throwable $e) {
            report($e);
            $baseDeDatos = 'error';
        }

        return response()->json([
            'estado' => $baseDeDatos,
            'base_de_datos' => $baseDeDatos,
            'version' => config('app.version'),
            'fecha' => now()->toIso8601String(),
        ], $baseDeDatos === 'ok' ? 200 : 503);
    }
}
