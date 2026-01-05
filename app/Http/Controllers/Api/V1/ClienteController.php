<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClienteRequest;
use App\Http\Responses\ApiResponse;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of clientes
     */
    public function index(Request $request): JsonResponse
    {
        $query = Cliente::with(['sede', 'usuarioAsignado']);

        // Filtros
        if ($request->has('sede_id')) {
            $query->where('sede_id', $request->sede_id);
        }

        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->has('usuario_asignado_id')) {
            $query->where('usuario_asignado_id', $request->usuario_asignado_id);
        }

        // Búsqueda
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nombres', 'like', "%{$search}%")
                    ->orWhere('apellidos', 'like', "%{$search}%")
                    ->orWhere('numero_documento', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $clientes = $query->paginate($request->per_page ?? 15);
        return $this->successResponse($clientes, 'Clientes obtenidos exitosamente');
    }

    /**
     * Store a newly created cliente
     */
    public function store(ClienteRequest $request): JsonResponse
    {
        $cliente = Cliente::create($request->validated());
        $cliente->load(['sede', 'usuarioAsignado']);
        return $this->createdResponse($cliente, 'Cliente creado exitosamente');
    }

    /**
     * Display the specified cliente
     */
    public function show(Cliente $cliente): JsonResponse
    {
        $cliente->load([
            'sede',
            'usuarioAsignado',
            'leads',
            'interacciones.usuario',
            'productos',
            'servicios'
        ]);
        return $this->successResponse($cliente);
    }

    /**
     * Update the specified cliente
     */
    public function update(ClienteRequest $request, Cliente $cliente): JsonResponse
    {
        $cliente->update($request->validated());
        $cliente->load(['sede', 'usuarioAsignado']);
        return $this->successResponse($cliente, 'Cliente actualizado exitosamente');
    }

    /**
     * Remove the specified cliente
     */
    public function destroy(Cliente $cliente): JsonResponse
    {
        $cliente->delete();
        return $this->successResponse(null, 'Cliente eliminado exitosamente');
    }

    /**
     * Get cliente's historial (interacciones + leads)
     */
    public function historial(Cliente $cliente): JsonResponse
    {
        $historial = $cliente->interacciones()
            ->with('usuario')
            ->orderBy('fecha_interaccion', 'desc')
            ->get();

        return $this->successResponse($historial, 'Historial obtenido exitosamente');
    }

    /**
     * Get cliente's productos y servicios contratados
     */
    public function contrataciones(Cliente $cliente): JsonResponse
    {
        $data = [
            'productos' => $cliente->productos()->withPivot([
                'cantidad', 'precio_unitario', 'descuento', 'total', 'fecha_contratacion', 'estado'
            ])->get(),
            'servicios' => $cliente->servicios()->withPivot([
                'precio', 'descuento', 'total', 'fecha_contratacion', 'fecha_inicio', 'fecha_fin', 'estado'
            ])->get(),
        ];

        return $this->successResponse($data, 'Contrataciones obtenidas exitosamente');
    }
}
