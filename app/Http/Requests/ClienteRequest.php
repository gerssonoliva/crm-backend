<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $clienteId = $this->route('cliente');

        return [
            'sede_id' => ['required', 'exists:sedes,id'],
            'tipo_documento' => ['required', 'in:DNI,RUC,CE,PASAPORTE'],
            'numero_documento' => ['required', 'string', 'max:20', 'unique:clientes,numero_documento,' . $clienteId],
            'nombres' => ['required', 'string', 'max:255'],
            'apellidos' => ['nullable', 'string', 'max:255'],
            'razon_social' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'celular' => ['nullable', 'string', 'max:20'],
            'direccion' => ['nullable', 'string'],
            'ciudad' => ['nullable', 'string', 'max:255'],
            'fecha_nacimiento' => ['nullable', 'date'],
            'genero' => ['nullable', 'in:M,F,O'],
            'estado' => ['required', 'in:activo,inactivo'],
            'usuario_asignado_id' => ['nullable', 'exists:users,id'],
            'notas' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'tipo_documento' => 'tipo de documento',
            'numero_documento' => 'número de documento',
            'razon_social' => 'razón social',
            'fecha_nacimiento' => 'fecha de nacimiento',
            'genero' => 'género',
            'usuario_asignado_id' => 'usuario asignado',
        ];
    }
}
