<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'nit_o_cedula' => ['required', 'string', 'max:30', 'unique:clientes,nit_o_cedula'],
            'telefono' => ['required', 'string', 'max:30'],
            'departamento' => ['required', 'string', 'max:100'],
            'ciudad' => ['required', 'string', 'max:100'],
            'direccion' => ['required', 'string', 'max:180'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del cliente es obligatorio.',
            'nit_o_cedula.required' => 'El NIT o cédula es obligatorio.',
            'nit_o_cedula.unique' => 'Ya existe un cliente con ese NIT o cédula.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'departamento.required' => 'El departamento es obligatorio.',
            'ciudad.required' => 'La ciudad es obligatoria.',
            'direccion.required' => 'La dirección es obligatoria.',
        ];
    }
}
