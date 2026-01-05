<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\InteraccionRequest;
use App\Http\Responses\ApiResponse;
use App\Models\Interaccion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InteraccionController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = Interaccion::with(['usuario', 'interaccionable']);

        if ($request->has('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->has('usuario_id')) {
            $query->where('usuario_id', $request->usuario_id);
        }

        if ($request->has('fecha_inicio') && $request->has('fecha_fin')) {
            $query->whereBetween('fecha_interaccion', [$request->fecha_inicio, $request->fecha_fin]);
        }

        $interacciones = $query->orderBy('fecha_interaccion', 'desc')
            ->paginate($request->per_page ?? 15);

        return $this->successResponse($interacciones, 'Interacciones obtenidas exitosamente');
    }

    public function store(InteraccionRequest $request): JsonResponse
    {
        $data = $request->validated();
        
        if (!isset($data['fecha_interaccion'])) {
            $data['fecha_interaccion'] = now();
        }

        $interaccion = Interaccion::create($data);
        $interaccion->load(['usuario', 'interaccionable']);

        return $this->createdResponse($interaccion, 'Interacción registrada exitosamente');
    }

    public function show(Interaccion $interaccion): JsonResponse
    {
        $interaccion->load(['usuario', 'interaccionable']);
        return $this->successResponse($interaccion);
    }

    public function update(InteraccionRequest $request, Interaccion $interaccion): JsonResponse
    {
        $interaccion->update($request->validated());
        $interaccion->load(['usuario', 'interaccionable']);
        return $this->successResponse($interaccion, 'Interacción actualizada exitosamente');
    }

    public function destroy(Interaccion $interaccion): JsonResponse
    {
        $interaccion->delete();
        return $this->successResponse(null, 'Interacción eliminada exitosamente');
    }

    /**
     * Obtener interacciones pendientes de seguimiento
     */
    public function pendientesSeguimiento(Request $request): JsonResponse
    {
        $interacciones = Interaccion::pendientesSeguimiento()
            ->with(['usuario', 'interaccionable'])
            ->get();

        return $this->successResponse($interacciones, 'Interacciones pendientes obtenidas exitosamente');
    }
}
