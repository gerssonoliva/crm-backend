<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductoRequest;
use App\Http\Responses\ApiResponse;
use App\Models\Producto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = Producto::with(['sede', 'proveedor']);

        if ($request->has('sede_id')) {
            $query->where('sede_id', $request->sede_id);
        }

        if ($request->has('activo')) {
            $query->where('activo', $request->boolean('activo'));
        }

        if ($request->has('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        if ($request->has('stock_bajo')) {
            $query->stockBajo();
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                    ->orWhere('codigo', 'like', "%{$search}%");
            });
        }

        $productos = $query->paginate($request->per_page ?? 15);
        return $this->successResponse($productos, 'Productos obtenidos exitosamente');
    }

    public function store(ProductoRequest $request): JsonResponse
    {
        $producto = Producto::create($request->validated());
        $producto->load(['sede', 'proveedor']);
        return $this->createdResponse($producto, 'Producto creado exitosamente');
    }

    public function show(Producto $producto): JsonResponse
    {
        $producto->load(['sede', 'proveedor', 'clientes']);
        return $this->successResponse($producto);
    }

    public function update(ProductoRequest $request, Producto $producto): JsonResponse
    {
        $producto->update($request->validated());
        $producto->load(['sede', 'proveedor']);
        return $this->successResponse($producto, 'Producto actualizado exitosamente');
    }

    public function destroy(Producto $producto): JsonResponse
    {
        $producto->delete();
        return $this->successResponse(null, 'Producto eliminado exitosamente');
    }
}
