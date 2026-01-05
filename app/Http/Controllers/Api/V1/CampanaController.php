<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\CampanaRequest;
use App\Http\Responses\ApiResponse;
use App\Models\Campana;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CampanaController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = Campana::with(['sede', 'responsable']);

        if ($request->has('sede_id')) {
            $query->where('sede_id', $request->sede_id);
        }

        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->has('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->has('responsable_id')) {
            $query->where('responsable_id', $request->responsable_id);
        }

        $campanas = $query->paginate($request->per_page ?? 15);
        return $this->successResponse($campanas, 'Campañas obtenidas exitosamente');
    }

    public function store(CampanaRequest $request): JsonResponse
    {
        $campana = Campana::create($request->validated());
        $campana->load(['sede', 'responsable']);
        return $this->createdResponse($campana, 'Campaña creada exitosamente');
    }

    public function show(Campana $campana): JsonResponse
    {
        $campana->load(['sede', 'responsable', 'leads']);
        return $this->successResponse($campana);
    }

    public function update(CampanaRequest $request, Campana $campana): JsonResponse
    {
        $campana->update($request->validated());
        $campana->load(['sede', 'responsable']);
        return $this->successResponse($campana, 'Campaña actualizada exitosamente');
    }

    public function destroy(Campana $campana): JsonResponse
    {
        $campana->delete();
        return $this->successResponse(null, 'Campaña eliminada exitosamente');
    }

    /**
     * Obtener métricas de la campaña
     */
    public function metricas(Campana $campana): JsonResponse
    {
        $totalLeads = $campana->leads()->count();
        $leadsConvertidos = $campana->leads()->where('convertido', true)->count();
        $costoPorLead = $campana->costo_por_lead;
        $roi = $campana->roi;

        $metricas = [
            'campana' => $campana->nombre,
            'presupuesto' => $campana->presupuesto,
            'gastado' => $campana->gastado,
            'disponible' => $campana->presupuesto - $campana->gastado,
            'total_leads' => $totalLeads,
            'leads_convertidos' => $leadsConvertidos,
            'tasa_conversion' => $totalLeads > 0 ? round(($leadsConvertidos / $totalLeads) * 100, 2) . '%' : '0%',
            'costo_por_lead' => $costoPorLead,
            'roi' => $roi . '%',
        ];

        return $this->successResponse($metricas, 'Métricas obtenidas exitosamente');
    }
}
