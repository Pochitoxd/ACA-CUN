<div class="grid sm:grid-cols-2 gap-6">
    @foreach ([
        'serial' => 'Serial',
        'marca' => 'Marca',
        'modelo' => 'Modelo',
        'usuario' => 'Usuario',
        'area' => 'Área (opcional)',
        'hostname' => 'Hostname (opcional)',
        'ip' => 'IP (opcional)',
    ] as $campo => $etiqueta)
        <div>
            <x-input-label :for="$campo" :value="$etiqueta" />
            <x-text-input :id="$campo" :name="$campo" type="text" class="mt-1 block w-full" :value="old($campo, $equipo->$campo)" />
            <x-input-error :messages="$errors->get($campo)" class="mt-2" />
        </div>
    @endforeach

    <div>
        <x-input-label for="estado" value="Estado" />
        <select id="estado" name="estado" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            @foreach (App\Enums\EstadoEquipo::cases() as $estado)
                <option value="{{ $estado->value }}" @selected(old('estado', $equipo->estado?->value) === $estado->value)>{{ $estado->value }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('estado')" class="mt-2" />
    </div>
</div>

<div class="mt-6 flex items-center gap-4">
    <x-primary-button>Guardar</x-primary-button>
    <a href="{{ route('equipos.index') }}" class="text-sm text-gray-600 hover:underline">Cancelar</a>
</div>
