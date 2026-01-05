<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProveedorRequest;
use App\Http\Responses\ApiResponse;
use App\Models\Proveedor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = Proveedor::with('sede');

        if ($request->has('sede_id')) {
            $query->where('sede_id', $request->sede_id);
        }

        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->has('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('razon_social', 'like', "%{$search}%")
                    ->orWhere('ruc', 'like', "%{$search}%");
            });
        }

        $proveedores = $query->paginate($request->per_page ?? 15);
        return $this->successResponse($proveedores, 'Proveedores obtenidos exitosamente');
    }

    public function store(ProveedorRequest $request): JsonResponse
    {
        $proveedor = Proveedor::create($request->validated());
        $proveedor->load('sede');
        return $this->createdResponse($proveedor, 'Proveedor creado exitosamente');
    }

    public function show(Proveedor $proveedor): JsonResponse
    {
        $proveedor->load(['sede', 'productos']);
        return $this->successResponse($proveedor);
    }

    public function update(ProveedorRequest $request, Proveedor $proveedor): JsonResponse
    {
        $proveedor->update($request->validated());
        $proveedor->load('sede');
        return $this->successResponse($proveedor, 'Proveedor actualizado exitosamente');
    }

    public function destroy(Proveedor $proveedor): JsonResponse
    {
        $proveedor->delete();
        return $this->successResponse(null, 'Proveedor eliminado exitosamente');
    }
}
