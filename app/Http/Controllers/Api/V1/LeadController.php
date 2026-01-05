<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\LeadRequest;
use App\Http\Responses\ApiResponse;
use App\Models\Lead;
use App\Models\NivelCrm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of leads
     */
    public function index(Request $request): JsonResponse
    {
        $query = Lead::with([
            'sede',
            'medioContacto',
            'nivelCrm',
            'usuarioAsignado',
            'campana'
        ]);

        // Filtros
        if ($request->has('sede_id')) {
            $query->where('sede_id', $request->sede_id);
        }

        if ($request->has('nivel_crm_id')) {
            $query->where('nivel_crm_id', $request->nivel_crm_id);
        }

        if ($request->has('usuario_asignado_id')) {
            $query->where('usuario_asignado_id', $request->usuario_asignado_id);
        }

        if ($request->has('campana_id')) {
            $query->where('campana_id', $request->campana_id);
        }

        if ($request->has('convertido')) {
            $query->where('convertido', $request->boolean('convertido'));
        } else {
            // Por defecto, solo mostrar leads activos (no convertidos)
            $query->where('convertido', false);
        }

        // Búsqueda
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nombres', 'like', "%{$search}%")
                    ->orWhere('apellidos', 'like', "%{$search}%")
                    ->orWhere('empresa', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $leads = $query->paginate($request->per_page ?? 15);
        return $this->successResponse($leads, 'Leads obtenidos exitosamente');
    }

    /**
     * Store a newly created lead
     */
    public function store(LeadRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Si no se especifica nivel, usar el inicial
        if (!isset($data['nivel_crm_id'])) {
            $nivelInicial = NivelCrm::where('es_inicial', true)->first();
            $data['nivel_crm_id'] = $nivelInicial?->id;
        }

        $lead = Lead::create($data);
        $lead->load(['sede', 'medioContacto', 'nivelCrm', 'usuarioAsignado', 'campana']);

        return $this->createdResponse($lead, 'Lead creado exitosamente');
    }

    /**
     * Display the specified lead
     */
    public function show(Lead $lead): JsonResponse
    {
        $lead->load([
            'sede',
            'medioContacto',
            'nivelCrm',
            'usuarioAsignado',
            'campana',
            'cliente',
            'interacciones.usuario'
        ]);
        return $this->successResponse($lead);
    }

    /**
     * Update the specified lead
     */
    public function update(LeadRequest $request, Lead $lead): JsonResponse
    {
        $lead->update($request->validated());
        $lead->load(['sede', 'medioContacto', 'nivelCrm', 'usuarioAsignado', 'campana']);
        return $this->successResponse($lead, 'Lead actualizado exitosamente');
    }

    /**
     * Remove the specified lead
     */
    public function destroy(Lead $lead): JsonResponse
    {
        $lead->delete();
        return $this->successResponse(null, 'Lead eliminado exitosamente');
    }

    /**
     * Mover lead a otro nivel del CRM
     */
    public function moverNivel(Request $request, Lead $lead): JsonResponse
    {
        $request->validate([
            'nivel_crm_id' => 'required|exists:niveles_crm,id',
            'notas' => 'nullable|string',
        ]);

        $nivelAnterior = $lead->nivelCrm;
        $lead->update(['nivel_crm_id' => $request->nivel_crm_id]);

        // Registrar interacción del cambio
        $lead->interacciones()->create([
            'tipo' => 'cambio_estado',
            'asunto' => 'Cambio de nivel',
            'descripcion' => "Movido de '{$nivelAnterior->nombre}' a '{$lead->nivelCrm->nombre}'. " . ($request->notas ?? ''),
            'usuario_id' => auth()->id() ?? 1,
            'fecha_interaccion' => now(),
        ]);

        $lead->load('nivelCrm');
        return $this->successResponse($lead, 'Lead movido exitosamente');
    }

    /**
     * Convertir lead a cliente
     */
    public function convertir(Request $request, Lead $lead): JsonResponse
    {
        if ($lead->convertido) {
            return $this->errorResponse('El lead ya fue convertido', 400);
        }

        $request->validate([
            'tipo_documento' => 'required|in:DNI,RUC,CE,PASAPORTE',
            'numero_documento' => 'required|string|max:20|unique:clientes,numero_documento',
            'razon_social' => 'nullable|string|max:255',
            'direccion' => 'nullable|string',
            'ciudad' => 'nullable|string|max:255',
        ]);

        $cliente = $lead->convertirACliente($request->all());

        return $this->successResponse([
            'lead' => $lead->fresh(),
            'cliente' => $cliente->load(['sede', 'usuarioAsignado'])
        ], 'Lead convertido a cliente exitosamente');
    }

    /**
     * Get historial de interacciones del lead
     */
    public function interacciones(Lead $lead): JsonResponse
    {
        $interacciones = $lead->interacciones()
            ->with('usuario')
            ->orderBy('fecha_interaccion', 'desc')
            ->get();

        return $this->successResponse($interacciones, 'Interacciones obtenidas exitosamente');
    }
}
