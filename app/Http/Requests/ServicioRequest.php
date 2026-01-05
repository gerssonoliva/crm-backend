<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServicioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $servicioId = $this->route('id');
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        
        $requiredRule = $isUpdate ? 'sometimes' : 'required';

        $rules = [
            'sede_id' => [$requiredRule, 'exists:sedes,id'],
            'nombre' => [$requiredRule, 'string', 'max:255'],
            'descripcion' => ['sometimes', 'nullable', 'string'],
            'categoria' => ['sometimes', 'nullable', 'string', 'max:255'],
            'precio' => [$requiredRule, 'numeric', 'min:0'],
            'tipo_precio' => [$requiredRule, 'in:fijo,hora,dia,mes,proyecto'],
            'duracion_estimada' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'activo' => ['sometimes', 'boolean'],
            'notas' => ['sometimes', 'nullable', 'string'],
        ];

        // Codigo validation
        /* $codigoRules = ['sometimes', 'string', 'max:50'];
        
        if ($isUpdate && $servicioId) {
            // En update, unique excluye el ID actual
            // $codigoRules[] = 'unique:servicios,codigo,' . $servicioId . ',id';
        } else {
            // En create, unique sin excepciones
            $codigoRules = ['required', 'string', 'max:50', 'unique:servicios,codigo'];
        }
        
        $rules['codigo'] = $codigoRules; */

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'codigo' => 'código',
            'descripcion' => 'descripción',
            'categoria' => 'categoría',
            'duracion_estimada' => 'duración estimada',
        ];
    }

    public function messages(): array
    {
        return [
            // 'codigo.unique' => 'El código ya está en uso por otro servicio.',
            'codigo.required' => 'El código es obligatorio.',
            'codigo.max' => 'El código no puede tener más de 50 caracteres.',
        ];
    }
}
