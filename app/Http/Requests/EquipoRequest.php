<?php

namespace App\Http\Requests;

use App\Enums\EstadoEquipo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EquipoRequest extends FormRequest
{
    /**
     * Reglas que debe cumplir un equipo al crearlo o editarlo.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            // Al editar, se ignora el serial del propio equipo
            'serial' => ['required', 'string', 'max:255', Rule::unique('equipos')->ignore($this->route('equipo'))],
            'marca' => ['required', 'string', 'max:255'],
            'modelo' => ['required', 'string', 'max:255'],
            'usuario' => ['required', 'string', 'max:255'],
            'area' => ['nullable', 'string', 'max:255'],
            'hostname' => ['nullable', 'string', 'max:255'],
            'ip' => ['nullable', 'ip'],
            'estado' => ['required', Rule::enum(EstadoEquipo::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'max' => 'El campo :attribute no puede superar :max caracteres.',
            'serial.unique' => 'Ya existe un equipo con ese serial.',
            'ip.ip' => 'La dirección IP no es válida.',
            'estado' => 'El estado seleccionado no es válido.',
        ];
    }
}
