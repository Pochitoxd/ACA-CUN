<?php

use App\Enums\EstadoEquipo;
use App\Models\Equipo;
use App\Models\User;

function datosEquipo(array $cambios = []): array
{
    return array_merge(['serial' => 'S1', 'marca' => 'HP', 'modelo' => 'G8', 'usuario' => 'Ana', 'area' => 'TI', 'hostname' => 'PC1', 'ip' => '192.168.1.5', 'estado' => 'Activo'], $cambios);
}

test('un visitante no entra al inventario', function (string $metodo, string $ruta) {
    Equipo::create(datosEquipo());
    $this->$metodo($ruta)->assertRedirect('/login');
    expect(Equipo::count())->toBe(1);
})->with([['get', '/equipos'], ['get', '/equipos/create'], ['post', '/equipos'], ['get', '/equipos/1'], ['get', '/equipos/1/edit'], ['put', '/equipos/1'], ['delete', '/equipos/1']]);

describe('con sesión iniciada', function () {
    beforeEach(fn () => $this->actingAs(User::factory()->create()));

    test('registra un equipo en cada estado', function (EstadoEquipo $estado) {
        $this->post('/equipos', datosEquipo(['estado' => $estado->value]))->assertRedirect('/equipos');
        expect(Equipo::sole()->estado)->toBe($estado);
    })->with(EstadoEquipo::cases());

    test('rechaza datos inválidos', function (array $cambios, string $campo) {
        Equipo::create(datosEquipo(['serial' => 'USADO']));
        $this->post('/equipos', datosEquipo($cambios))->assertSessionHasErrors($campo);
        expect(Equipo::count())->toBe(1);
    })->with([[['serial' => ''], 'serial'], [['serial' => 'USADO'], 'serial'], [['marca' => ''], 'marca'], [['ip' => 'hola'], 'ip'], [['estado' => 'Perdido'], 'estado']]);

    test('muestra, edita y elimina un equipo', function () {
        $equipo = Equipo::create(datosEquipo());
        $this->get('/equipos')->assertOk()->assertSee('S1');
        $this->get('/equipos/create')->assertOk();
        $this->get("/equipos/{$equipo->id}")->assertOk()->assertSee('192.168.1.5');
        $this->get("/equipos/{$equipo->id}/edit")->assertOk()->assertSee('S1');
        $this->put("/equipos/{$equipo->id}", datosEquipo(['usuario' => 'Luis']))->assertRedirect('/equipos');
        expect($equipo->fresh()->usuario)->toBe('Luis');
        $this->delete("/equipos/{$equipo->id}")->assertRedirect('/equipos');
        expect(Equipo::count())->toBe(0);
    });

    test('la lista está paginada', function () {
        foreach (range(1, 16) as $i) {
            Equipo::create(datosEquipo(['serial' => "S$i"]));
        }
        $this->get('/equipos')->assertViewHas('equipos', fn ($p) => $p->count() === 15 && $p->total() === 16);
    });
});
