<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Inventario de equipos</h2>
            <a href="{{ route('equipos.create') }}" class="px-4 py-2 bg-gray-800 rounded-md text-sm font-semibold text-white hover:bg-gray-700">Nuevo equipo</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('mensaje'))
                <p role="status" class="mb-4 rounded-md bg-green-100 px-4 py-3 text-green-800">{{ session('mensaje') }}</p>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            @foreach (['Serial', 'Marca', 'Modelo', 'Usuario', 'Área', 'Hostname', 'IP', 'Estado', 'Acciones'] as $columna)
                                <th class="px-4 py-3 font-semibold">{{ $columna }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-900">
                        @forelse ($equipos as $equipo)
                            <tr>
                                <td class="px-4 py-3">{{ $equipo->serial }}</td>
                                <td class="px-4 py-3">{{ $equipo->marca }}</td>
                                <td class="px-4 py-3">{{ $equipo->modelo }}</td>
                                <td class="px-4 py-3">{{ $equipo->usuario }}</td>
                                <td class="px-4 py-3">{{ $equipo->area }}</td>
                                <td class="px-4 py-3">{{ $equipo->hostname }}</td>
                                <td class="px-4 py-3">{{ $equipo->ip }}</td>
                                <td class="px-4 py-3">{{ $equipo->estado->value }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-3">
                                        <a href="{{ route('equipos.show', $equipo) }}" class="text-indigo-600 hover:underline">Ver</a>
                                        <a href="{{ route('equipos.edit', $equipo) }}" class="text-indigo-600 hover:underline">Editar</a>
                                        <form action="{{ route('equipos.destroy', $equipo) }}" method="POST" x-data x-on:submit="confirm('¿Eliminar este equipo?') || $event.preventDefault()">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-6 text-center text-gray-500">No hay equipos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $equipos->links() }}</div>
        </div>
    </div>
</x-app-layout>
