<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MedioContactoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        $rules = [
            'icono' => ['nullable', 'string', 'max:50'],
            'color' => ['nullable', 'string', 'max:7'], // Formato hex: #FFFFFF
            'activo' => ['nullable', 'boolean'],
        ];

        // Solo validar nombre en creación
        if (!$isUpdate) {
            $rules['nombre'] = ['required', 'string', 'max:100', 'unique:medios_contacto,nombre'];
        } else {
            // En edición, nombre es opcional
            if ($this->filled('nombre')) {
                $medioId = $this->route('medio_contacto') ?? $this->route('medios_contacto');
                $rules['nombre'] = ['string', 'max:100', 'unique:medios_contacto,nombre,' . $medioId];
            }
        }

        return $rules;
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'nombre' => 'nombre',
            'icono' => 'icono',
            'color' => 'color',
            'activo' => 'activo',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del medio de contacto es obligatorio',
            'nombre.unique' => 'Ya existe un medio de contacto con este nombre',
            'nombre.max' => 'El nombre no puede exceder los 100 caracteres',
            'color.max' => 'El color debe estar en formato hex (#FFFFFF)',
        ];
    }
}
