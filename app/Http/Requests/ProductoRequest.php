<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productoId = $this->route('producto');

        return [
            'sede_id' => ['required', 'exists:sedes,id'],
            'codigo' => ['required', 'string', 'max:50', 'unique:productos,codigo,' . $productoId],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'categoria' => ['nullable', 'string', 'max:255'],
            'precio_venta' => ['required', 'numeric', 'min:0'],
            'precio_compra' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
            'unidad_medida' => ['required', 'string', 'max:10'],
            'activo' => ['boolean'],
            'proveedor_id' => ['nullable', 'exists:proveedores,id'],
            'notas' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'codigo' => 'código',
            'descripcion' => 'descripción',
            'categoria' => 'categoría',
            'stock_minimo' => 'stock mínimo',
            'unidad_medida' => 'unidad de medida',
            'proveedor_id' => 'proveedor',
        ];
    }
}
