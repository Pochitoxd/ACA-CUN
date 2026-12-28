<?php

use App\Models\Equipo;
use App\Models\User;

test('un visitante ve el inicio sin datos del inventario', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Iniciar sesión')
        ->assertDontSee('Equipos registrados');
});

test('con sesión se muestra la cantidad real de equipos', function () {
    foreach (['S1', 'S2'] as $serial) {
        Equipo::create(['serial' => $serial, 'marca' => 'HP', 'modelo' => 'G8', 'usuario' => 'Ana']);
    }

    $this->actingAs(User::factory()->create())
        ->get('/')
        ->assertOk()
        ->assertSee('Equipos registrados')
        ->assertViewHas('totalEquipos', 2);
});
