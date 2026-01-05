<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sede_id' => ['required', 'exists:sedes,id'],
            'nombres' => ['required', 'string', 'max:255'],
            'apellidos' => ['nullable', 'string', 'max:255'],
            'empresa' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'celular' => ['nullable', 'string', 'max:20'],
            'medio_contacto_id' => ['required', 'exists:medios_contacto,id'],
            'nivel_crm_id' => ['nullable', 'exists:niveles_crm,id'],
            'usuario_asignado_id' => ['nullable', 'exists:users,id'],
            'campana_id' => ['nullable', 'exists:campanas,id'],
            'valor_estimado' => ['nullable', 'numeric', 'min:0'],
            'probabilidad' => ['nullable', 'integer', 'min:0', 'max:100'],
            'fecha_esperada_cierre' => ['nullable', 'date'],
            'necesidad' => ['nullable', 'string'],
            'notas' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'medio_contacto_id' => 'medio de contacto',
            'nivel_crm_id' => 'nivel CRM',
            'usuario_asignado_id' => 'usuario asignado',
            'campana_id' => 'campaña',
            'valor_estimado' => 'valor estimado',
            'fecha_esperada_cierre' => 'fecha esperada de cierre',
        ];
    }
}
