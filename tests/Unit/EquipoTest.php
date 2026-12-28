<?php

use App\Enums\EstadoEquipo;
use App\Models\Equipo;

test('solo existen los cuatro estados definidos', function () {
    expect(array_column(EstadoEquipo::cases(), 'value'))
        ->toBe(['Activo', 'Mantenimiento', 'Bodega', 'Baja']);
});

test('un estado desconocido no es válido', function () {
    expect(EstadoEquipo::tryFrom('Perdido'))->toBeNull();
});

test('el modelo convierte el estado en un valor del enum', function () {
    $equipo = new Equipo(['estado' => 'Bodega']);

    expect($equipo->estado)->toBe(EstadoEquipo::Bodega);
});

test('el modelo ignora los campos que no se pueden asignar', function () {
    $equipo = new Equipo(['serial' => 'S1', 'id' => 99]);

    expect($equipo->serial)->toBe('S1')->and($equipo->id)->toBeNull();
});
