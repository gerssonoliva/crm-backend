<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Models\Lead;
use App\Models\NivelCrm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CanvasController extends Controller
{
    use ApiResponse;

    /**
     * Obtener leads agrupados por nivel (vista Kanban)
     */
    public function index(Request $request): JsonResponse
    {
        $query = Lead::with([
            'usuarioAsignado',
            'medioContacto',
            'campana'
        ])->where('convertido', false);

        // Filtros
        if ($request->has('sede_id')) {
            $query->where('sede_id', $request->sede_id);
        }

        if ($request->has('usuario_asignado_id')) {
            $query->where('usuario_asignado_id', $request->usuario_asignado_id);
        }

        if ($request->has('campana_id')) {
            $query->where('campana_id', $request->campana_id);
        }

        $leads = $query->get();

        // Obtener niveles activos ordenados
        $niveles = NivelCrm::activos()->get();

        // Agrupar leads por nivel
        $canvas = $niveles->map(function ($nivel) use ($leads) {
            return [
                'nivel' => $nivel,
                'leads' => $leads->where('nivel_crm_id', $nivel->id)->values(),
                'total' => $leads->where('nivel_crm_id', $nivel->id)->count(),
                'valor_total' => $leads->where('nivel_crm_id', $nivel->id)->sum('valor_estimado'),
            ];
        });

        return $this->successResponse($canvas, 'Canvas obtenido exitosamente');
    }

    /**
     * Mover un lead entre niveles (drag & drop)
     */
    public function moverLead(Request $request): JsonResponse
    {
        $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'nivel_crm_id' => 'required|exists:niveles_crm,id',
            'orden' => 'nullable|integer',
        ]);

        $lead = Lead::findOrFail($request->lead_id);
        $nivelAnterior = $lead->nivelCrm;

        $lead->update([
            'nivel_crm_id' => $request->nivel_crm_id,
        ]);

        // Registrar el cambio como interacción
        $lead->interacciones()->create([
            'tipo' => 'cambio_estado',
            'asunto' => 'Cambio de nivel en canvas',
            'descripcion' => "Movido de '{$nivelAnterior->nombre}' a '{$lead->nivelCrm->nombre}'",
            'usuario_id' => auth()->id() ?? 1,
            'fecha_interaccion' => now(),
        ]);

        $lead->load(['nivelCrm', 'usuarioAsignado', 'medioContacto']);

        return $this->successResponse($lead, 'Lead movido exitosamente');
    }

    /**
     * Estadísticas del canvas
     */
    public function estadisticas(Request $request): JsonResponse
    {
        $query = Lead::query();

        if ($request->has('sede_id')) {
            $query->where('sede_id', $request->sede_id);
        }

        if ($request->has('usuario_asignado_id')) {
            $query->where('usuario_asignado_id', $request->usuario_asignado_id);
        }

        $stats = [
            'total_leads_activos' => $query->clone()->where('convertido', false)->count(),
            'total_leads_convertidos' => $query->clone()->where('convertido', true)->count(),
            'valor_total_estimado' => $query->clone()->where('convertido', false)->sum('valor_estimado'),
            'por_nivel' => NivelCrm::activos()->get()->map(function ($nivel) use ($query) {
                $leadsEnNivel = $query->clone()->where('nivel_crm_id', $nivel->id)->where('convertido', false);
                return [
                    'nivel' => $nivel->nombre,
                    'color' => $nivel->color,
                    'total' => $leadsEnNivel->count(),
                    'valor_total' => $leadsEnNivel->sum('valor_estimado'),
                ];
            }),
        ];

        return $this->successResponse($stats, 'Estadísticas obtenidas exitosamente');
    }
}
