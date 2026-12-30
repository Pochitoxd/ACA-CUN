<?php

use App\Models\Equipo;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

test('las respuestas llevan cabeceras de seguridad', function () {
    $this->get('/login')
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeaderMissing('Strict-Transport-Security');
    expect($this->get('/login')->headers->get('Content-Security-Policy'))->toContain("frame-ancestors 'none'");
});

test('con HTTPS se exige conexión segura', function () {
    $this->get('https://localhost/login')->assertHeader('Strict-Transport-Security');
});

test('el registro se puede cerrar', function () {
    config(['app.registro_abierto' => false]);

    $this->get('/register')->assertNotFound();
    $this->post('/register', ['name' => 'X', 'email' => 'x@x.co', 'password' => 'secreta123', 'password_confirmation' => 'secreta123'])->assertNotFound();
    $this->get('/')->assertDontSee('Crear cuenta');
    expect(User::count())->toBe(0);
});

test('el administrador crea cuentas por consola', function () {
    $this->artisan('usuario:crear', ['nombre' => 'Ana', 'correo' => 'ana@x.co'])
        ->expectsQuestion('Contraseña', 'secreta123')->assertExitCode(0);
    $this->artisan('usuario:crear', ['nombre' => 'Ana', 'correo' => 'ana@x.co'])
        ->expectsQuestion('Contraseña', 'secreta123')->assertExitCode(1);
    expect(User::count())->toBe(1);
});

test('el texto con HTML se muestra escapado', function () {
    Equipo::create(['serial' => '<script>alert(1)</script>', 'marca' => 'HP', 'modelo' => 'G8', 'usuario' => 'Ana']);

    $this->actingAs(User::factory()->create())->get('/equipos')
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('<script>alert(1)</script>');
});

test('health responde 200 con la base de datos disponible', function () {
    $this->getJson('/health')->assertOk()->assertJson(['estado' => 'ok', 'base_de_datos' => 'ok']);
});

test('health responde 503 si falla la base de datos', function () {
    DB::shouldReceive('select')->andThrow(new RuntimeException('sin conexión'));

    $this->getJson('/health')->assertStatus(503)->assertJson(['base_de_datos' => 'error'])->assertDontSee('sin conexión');
});

test('se registran las solicitudes y los cambios del inventario', function () {
    Log::spy();
    $usuario = User::factory()->create();
    $equipo = Equipo::create(['serial' => 'S1', 'marca' => 'HP', 'modelo' => 'G8', 'usuario' => 'Ana']);

    $this->actingAs($usuario)->delete("/equipos/{$equipo->id}");

    Log::shouldHaveReceived('info')->with('equipo.eliminado', ['equipo_id' => $equipo->id, 'usuario_id' => $usuario->id]);
    Log::shouldHaveReceived('info')->withArgs(fn ($mensaje, $datos) => $mensaje === 'solicitud' && $datos['ruta'] === 'equipos/{equipo}' && $datos['estado'] === 302);
});
