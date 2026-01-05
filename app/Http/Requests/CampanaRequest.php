<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CampanaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sede_id' => ['required', 'exists:sedes,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'tipo' => ['required', 'in:facebook,instagram,google,linkedin,tiktok,email,otro'],
            'presupuesto' => ['required', 'numeric', 'min:0'],
            'gastado' => ['nullable', 'numeric', 'min:0'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after:fecha_inicio'],
            'estado' => ['required', 'in:planificada,activa,pausada,finalizada'],
            'responsable_id' => ['required', 'exists:users,id'],
            'objetivo' => ['nullable', 'string', 'max:255'],
            'notas' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'descripcion' => 'descripción',
            'responsable_id' => 'responsable',
        ];
    }
}
