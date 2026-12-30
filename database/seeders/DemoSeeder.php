<?php

namespace Database\Seeders;

use App\Enums\EstadoEquipo;
use App\Models\Equipo;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Datos ficticios para las pruebas E2E y de carga. Nunca para producción.
 */
class DemoSeeder extends Seeder
{
    private const EQUIPOS = 2000;

    public function run(): void
    {
        $clave = getenv('DEMO_PASSWORD');

        if (! $clave) {
            throw new RuntimeException('Defina la variable DEMO_PASSWORD antes de cargar los datos de prueba.');
        }

        User::firstOrCreate(
            ['email' => 'demo@aca-cun.test'],
            ['name' => 'Demo', 'password' => $clave],
        )->markEmailAsVerified();

        $estados = EstadoEquipo::cases();
        $ahora = now();

        foreach (array_chunk(range(1, self::EQUIPOS), 500) as $grupo) {
            Equipo::insertOrIgnore(array_map(fn (int $i) => [
                'serial' => sprintf('DEMO-%04d', $i),
                'marca' => ['HP', 'Dell', 'Lenovo'][$i % 3],
                'modelo' => 'Modelo '.($i % 20),
                'usuario' => "Usuario {$i}",
                'area' => ['TI', 'Ventas', 'Finanzas'][$i % 3],
                'hostname' => "PC-{$i}",
                'ip' => '10.0.'.intdiv($i, 250).'.'.($i % 250 + 1),
                'estado' => $estados[$i % count($estados)]->value,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ], $grupo));
        }
    }
}
