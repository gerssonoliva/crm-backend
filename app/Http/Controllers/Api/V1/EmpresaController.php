<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmpresaRequest;
use App\Http\Responses\ApiResponse;
use App\Models\Empresa;
use Illuminate\Http\JsonResponse;

class EmpresaController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of empresas
     */
    public function index(): JsonResponse
    {
        $empresas = Empresa::with('sedes')->get();
        return $this->successResponse($empresas, 'Empresas obtenidas exitosamente');
    }

    /**
     * Store a newly created empresa
     */
    public function store(EmpresaRequest $request): JsonResponse
    {
        $empresa = Empresa::create($request->validated());
        return $this->createdResponse($empresa, 'Empresa creada exitosamente');
    }

    /**
     * Display the specified empresa
     */
    public function show(Empresa $empresa): JsonResponse
    {
        $empresa->load('sedes');
        return $this->successResponse($empresa);
    }

    /**
     * Update the specified empresa
     */
    public function update(EmpresaRequest $request, Empresa $empresa): JsonResponse
    {
        $empresa->update($request->validated());
        return $this->successResponse($empresa, 'Empresa actualizada exitosamente');
    }

    /**
     * Remove the specified empresa
     */
    public function destroy(Empresa $empresa): JsonResponse
    {
        $empresa->delete();
        return $this->successResponse(null, 'Empresa eliminada exitosamente');
    }
}
