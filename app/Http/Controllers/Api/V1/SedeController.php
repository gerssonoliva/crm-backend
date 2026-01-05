<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SedeRequest;
use App\Http\Responses\ApiResponse;
use App\Models\Sede;
use Illuminate\Http\JsonResponse;

class SedeController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of sedes
     */
    public function index(): JsonResponse
    {
        $sedes = Sede::with('empresa')->get();
        return $this->successResponse($sedes, 'Sedes obtenidas exitosamente');
    }

    /**
     * Store a newly created sede
     */
    public function store(SedeRequest $request): JsonResponse
    {
        $sede = Sede::create($request->validated());
        $sede->load('empresa');
        return $this->createdResponse($sede, 'Sede creada exitosamente');
    }

    /**
     * Display the specified sede
     */
    public function show(Sede $sede): JsonResponse
    {
        $sede->load('empresa');
        return $this->successResponse($sede);
    }

    /**
     * Update the specified sede
     */
    public function update(SedeRequest $request, Sede $sede): JsonResponse
    {
        $sede->update($request->validated());
        $sede->load('empresa');
        return $this->successResponse($sede, 'Sede actualizada exitosamente');
    }

    /**
     * Remove the specified sede
     */
    public function destroy(Sede $sede): JsonResponse
    {
        $sede->delete();
        return $this->successResponse(null, 'Sede eliminada exitosamente');
    }
}
