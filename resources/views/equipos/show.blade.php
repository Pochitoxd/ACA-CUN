<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Equipo {{ $equipo->serial }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <dl class="grid sm:grid-cols-2 gap-6">
                    @foreach ([
                        'Serial' => $equipo->serial,
                        'Marca' => $equipo->marca,
                        'Modelo' => $equipo->modelo,
                        'Usuario' => $equipo->usuario,
                        'Área' => $equipo->area,
                        'Hostname' => $equipo->hostname,
                        'IP' => $equipo->ip,
                        'Estado' => $equipo->estado->value,
                    ] as $campo => $valor)
                        <div>
                            <dt class="text-sm text-gray-500">{{ $campo }}</dt>
                            <dd class="text-gray-900">{{ $valor ?? 'Sin dato' }}</dd>
                        </div>
                    @endforeach
                </dl>

                <div class="mt-6 flex gap-4 text-sm">
                    <a href="{{ route('equipos.edit', $equipo) }}" class="text-indigo-600 hover:underline">Editar</a>
                    <a href="{{ route('equipos.index') }}" class="text-gray-600 hover:underline">Volver al inventario</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
