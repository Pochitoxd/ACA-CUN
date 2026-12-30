<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ACA-CUN</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100 text-gray-900">
    <nav class="bg-gray-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="text-lg font-semibold">ACA-CUN</a>

            <div class="flex gap-6 text-sm">
                @auth
                    <a href="{{ route('equipos.index') }}" class="hover:underline">Equipos</a>
                @else
                    <a href="{{ route('login') }}" class="hover:underline">Iniciar sesión</a>
                    @if (config('app.registro_abierto'))
                        <a href="{{ route('register') }}" class="hover:underline">Crear cuenta</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold">Sistema de Gestión TI</h1>

        <div class="mt-8 grid gap-6 sm:grid-cols-3">
            <a href="{{ route('equipos.index') }}" class="bg-white shadow-sm rounded-lg p-6 hover:shadow-md">
                <h2 class="font-semibold">💻 Equipos</h2>
                @auth
                    <p class="mt-2 text-3xl font-bold">{{ $totalEquipos }}</p>
                    <p class="text-sm text-gray-600">Equipos registrados</p>
                @else
                    <p class="mt-2 text-sm text-gray-600">Inicia sesión para ver el inventario.</p>
                @endauth
            </a>

            @foreach (['🖥️ Servidores', '🎫 Tickets'] as $modulo)
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h2 class="font-semibold">{{ $modulo }}</h2>
                    <p class="mt-2 text-sm text-gray-600">Próximamente</p>
                </div>
            @endforeach
        </div>
    </main>
</body>
</html>
