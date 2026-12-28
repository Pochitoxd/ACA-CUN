<?php

namespace App\Http\Controllers;

use App\Enums\EstadoEquipo;
use App\Http\Requests\EquipoRequest;
use App\Models\Equipo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EquipoController extends Controller
{
    private const POR_PAGINA = 15;

    public function index(): View
    {
        return view('equipos.index', [
            'equipos' => Equipo::latest('id')->paginate(self::POR_PAGINA),
        ]);
    }

    public function create(): View
    {
        return view('equipos.create', [
            'equipo' => new Equipo(['estado' => EstadoEquipo::Activo]),
        ]);
    }

    public function store(EquipoRequest $request): RedirectResponse
    {
        Equipo::create($request->validated());

        return redirect()->route('equipos.index')->with('mensaje', 'Equipo registrado.');
    }

    public function show(Equipo $equipo): View
    {
        return view('equipos.show', compact('equipo'));
    }

    public function edit(Equipo $equipo): View
    {
        return view('equipos.edit', compact('equipo'));
    }

    public function update(EquipoRequest $request, Equipo $equipo): RedirectResponse
    {
        $equipo->update($request->validated());

        return redirect()->route('equipos.index')->with('mensaje', 'Equipo actualizado.');
    }

    public function destroy(Equipo $equipo): RedirectResponse
    {
        $equipo->delete();

        return redirect()->route('equipos.index')->with('mensaje', 'Equipo eliminado.');
    }
}
