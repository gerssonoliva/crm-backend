<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProveedorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $proveedorId = $this->route('proveedor');

        return [
            'sede_id' => ['required', 'exists:sedes,id'],
            'razon_social' => ['required', 'string', 'max:255'],
            'nombre_comercial' => ['nullable', 'string', 'max:255'],
            'ruc' => ['required', 'string', 'max:20', 'unique:proveedores,ruc,' . $proveedorId],
            'telefono' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'direccion' => ['nullable', 'string'],
            'contacto_nombre' => ['nullable', 'string', 'max:255'],
            'contacto_telefono' => ['nullable', 'string', 'max:20'],
            'contacto_email' => ['nullable', 'email', 'max:255'],
            'tipo' => ['required', 'in:producto,servicio,mixto'],
            'estado' => ['required', 'in:activo,inactivo'],
            'notas' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'razon_social' => 'razón social',
            'nombre_comercial' => 'nombre comercial',
            'direccion' => 'dirección',
        ];
    }
}
