<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServicioRequest;
use App\Http\Responses\ApiResponse;
use App\Models\Servicio;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = Servicio::with('sede');

        if ($request->has('sede_id')) {
            $query->where('sede_id', $request->sede_id);
        }

        if ($request->has('activo')) {
            $query->where('activo', $request->boolean('activo'));
        }

        if ($request->has('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                    ->orWhere('codigo', 'like', "%{$search}%");
            });
        }

        $servicios = $query->paginate($request->per_page ?? 15);
        return $this->success($servicios, 'Servicios obtenidos exitosamente');
    }

    public function store(ServicioRequest $request): JsonResponse
    {
        $servicio = Servicio::create($request->validated());
        $servicio->load('sede');
        return $this->success($servicio, 'Servicio creado exitosamente', 201);

    }

    public function show(Servicio $servicio): JsonResponse
    {
        $servicio->load(['sede', 'clientes']);
        return $this->success($servicio);
    }

    public function update(ServicioRequest $request, $id): JsonResponse
    {
        $servicio = Servicio::findOrFail($id);
        
        $data = $request->only([
            'sede_id',
            'codigo',
            'nombre',
            'descripcion',
            'categoria',
            'precio',
            'tipo_precio',
            'duracion_estimada',
            'activo',
            'notas'
        ]);
        
        $servicio->fill($data);
        $servicio->save();
        $servicio->load('sede');
        
        return $this->success($servicio, 'Servicio actualizado exitosamente');
    }

    public function destroy($id): JsonResponse
    {
        $servicio = Servicio::findOrFail($id);
        $servicio->delete();
        return $this->success(null, 'Servicio eliminado exitosamente');
    }
}
