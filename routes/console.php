<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

Artisan::command('usuario:crear {nombre} {correo}', function (string $nombre, string $correo) {
    $datos = ['name' => $nombre, 'email' => $correo, 'password' => $this->secret('Contraseña')];

    $validador = Validator::make($datos, [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users'],
        'password' => ['required', Password::defaults()],
    ]);

    if ($validador->fails()) {
        foreach ($validador->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }

    User::create($datos)->markEmailAsVerified();
    $this->info("Usuario {$correo} creado.");
})->purpose('Crear una cuenta cuando el registro público está cerrado');
