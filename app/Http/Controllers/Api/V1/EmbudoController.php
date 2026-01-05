<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Models\Lead;
use App\Models\Cliente;
use App\Models\NivelCrm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmbudoController extends Controller
{
    use ApiResponse;

    /**
     * Obtener métricas del embudo de ventas
     */
    public function index(Request $request): JsonResponse
    {
        $query = Lead::query();

        // Filtros
        if ($request->has('sede_id')) {
            $query->where('sede_id', $request->sede_id);
        }

        if ($request->has('usuario_asignado_id')) {
            $query->where('usuario_asignado_id', $request->usuario_asignado_id);
        }

        if ($request->has('fecha_inicio') && $request->has('fecha_fin')) {
            $query->whereBetween('created_at', [$request->fecha_inicio, $request->fecha_fin]);
        }

        // Métricas generales
        $totalLeads = $query->clone()->count();
        $leadsConvertidos = $query->clone()->where('convertido', true)->count();
        $leadsActivos = $query->clone()->where('convertido', false)->count();

        $tasaCierre = $totalLeads > 0 ? round(($leadsConvertidos / $totalLeads) * 100, 2) : 0;

        // Leads por nivel
        $leadsPorNivel = NivelCrm::activos()
            ->withCount(['leads' => function ($q) use ($query, $request) {
                $q->where('convertido', false);
                if ($request->has('sede_id')) {
                    $q->where('sede_id', $request->sede_id);
                }
                if ($request->has('usuario_asignado_id')) {
                    $q->where('usuario_asignado_id', $request->usuario_asignado_id);
                }
            }])
            ->get()
            ->map(function ($nivel) use ($query, $request) {
                $leadsEnNivel = Lead::where('nivel_crm_id', $nivel->id)
                    ->where('convertido', false);

                if ($request->has('sede_id')) {
                    $leadsEnNivel->where('sede_id', $request->sede_id);
                }
                if ($request->has('usuario_asignado_id')) {
                    $leadsEnNivel->where('usuario_asignado_id', $request->usuario_asignado_id);
                }

                return [
                    'nivel' => $nivel->nombre,
                    'color' => $nivel->color,
                    'orden' => $nivel->orden,
                    'total' => $leadsEnNivel->count(),
                    'valor_estimado' => $leadsEnNivel->sum('valor_estimado'),
                    'probabilidad_promedio' => $leadsEnNivel->avg('probabilidad') ?? 0,
                ];
            });

        // Conversiones (leads que se volvieron clientes)
        $conversiones = $query->clone()
            ->where('convertido', true)
            ->with('cliente')
            ->get()
            ->map(function ($lead) {
                $totalVentas = 0;

                if ($lead->cliente) {
                    $totalProductos = $lead->cliente->productos->sum('pivot.total');
                    $totalServicios = $lead->cliente->servicios->sum('pivot.total');
                    $totalVentas = $totalProductos + $totalServicios;
                }

                return [
                    'lead_id' => $lead->id,
                    'cliente_id' => $lead->cliente_id,
                    'nombre' => $lead->nombre_completo,
                    'fecha_conversion' => $lead->fecha_conversion,
                    'valor_estimado' => $lead->valor_estimado,
                    'valor_real' => $totalVentas,
                ];
            });

        $ingresosTotales = $conversiones->sum('valor_real');

        $embudo = [
            'metricas_generales' => [
                'total_leads' => $totalLeads,
                'leads_activos' => $leadsActivos,
                'leads_convertidos' => $leadsConvertidos,
                'tasa_cierre' => $tasaCierre . '%',
                'ingresos_totales' => $ingresosTotales,
            ],
            'leads_por_nivel' => $leadsPorNivel,
            'conversiones' => $conversiones,
        ];

        return $this->successResponse($embudo, 'Embudo de ventas obtenido exitosamente');
    }

    /**
     * Análisis de tiempo en cada nivel
     */
    public function tiempoPorNivel(Request $request): JsonResponse
    {
        // Esta métrica requiere tracking de cambios de nivel
        // Por ahora retornamos estructura básica
        $niveles = NivelCrm::activos()->get()->map(function ($nivel) {
            return [
                'nivel' => $nivel->nombre,
                'tiempo_promedio_dias' => 0, // Implementar con tabla de historial de cambios
            ];
        });

        return $this->successResponse($niveles, 'Tiempo por nivel obtenido exitosamente');
    }
}
