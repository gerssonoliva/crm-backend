<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InteraccionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'interaccionable_type' => ['required', 'string', 'in:App\Models\Lead,App\Models\Cliente'],
            'interaccionable_id' => ['required', 'integer'],
            'tipo' => ['required', 'in:llamada,email,reunion,whatsapp,nota,cambio_estado'],
            'asunto' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['required', 'string'],
            'usuario_id' => ['required', 'exists:users,id'],
            'fecha_interaccion' => ['nullable', 'date'],
            'duracion' => ['nullable', 'integer', 'min:0'],
            'resultado' => ['nullable', 'in:exitoso,pendiente,sin_respuesta,otro'],
            'fecha_seguimiento' => ['nullable', 'date', 'after:fecha_interaccion'],
        ];
    }

    public function attributes(): array
    {
        return [
            'descripcion' => 'descripción',
            'usuario_id' => 'usuario',
            'fecha_interaccion' => 'fecha de interacción',
            'duracion' => 'duración',
        ];
    }
}
