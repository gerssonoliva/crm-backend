<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\MedioContactoRequest;
use App\Http\Responses\ApiResponse;
use App\Models\MedioContacto;
use Illuminate\Http\Request;

class MedioContactoController extends Controller
{
    use ApiResponse;

    /**
     * Listar todos los medios de contacto
     */
    public function index(Request $request)
    {
        $query = MedioContacto::query();

        // Filtro por activo
        if ($request->has('activo')) {
            $query->where('activo', $request->activo);
        }

        // Búsqueda por nombre
        if ($request->filled('search')) {
            $query->where('nombre', 'like', '%' . $request->search . '%');
        }

        // Ordenar
        $query->orderBy('nombre', 'asc');

        $medios = $request->has('per_page') 
            ? $query->paginate($request->per_page)
            : $query->get();

        return $this->success($medios);
    }

    /**
     * Crear un nuevo medio de contacto
     */
    public function store(MedioContactoRequest $request)
    {
        $medio = MedioContacto::create($request->validated());

        return $this->success($medio, 'Medio de contacto creado exitosamente', 201);
    }

    /**
     * Mostrar un medio de contacto específico
     */
    public function show(MedioContacto $medioContacto)
    {
        // Cargar conteo de leads asociados
        $medioContacto->loadCount('leads');

        return $this->success($medioContacto);
    }

    /**
     * Actualizar un medio de contacto
     */
    public function update(MedioContactoRequest $request, $id)
    {
        $medioContacto = MedioContacto::findOrFail($id);
        
        $data = $request->only(['nombre', 'icono', 'color', 'activo']);
        
        $medioContacto->fill($data);
        $medioContacto->save();
        
        return $this->success($medioContacto, 'Medio de contacto actualizado exitosamente');
    }

    /**
     * Eliminar un medio de contacto (soft delete)
     */
    public function destroy($id)
    {
        $medioContacto = MedioContacto::findOrFail($id);
        
        // Verificar si tiene leads asociados activos
        if ($medioContacto->leads()->exists()) {
            return $this->error(
                'No se puede eliminar este medio de contacto porque tiene leads asociados',
                400
            );
        }

        // Soft delete
        $medioContacto->delete();

        return $this->success(null, 'Medio de contacto eliminado exitosamente');
    }

    /**
     * Restaurar un medio de contacto eliminado
     */
    public function restore($id)
    {
        $medioContacto = MedioContacto::withTrashed()->findOrFail($id);
        
        if (!$medioContacto->trashed()) {
            return $this->error('Este medio de contacto no está eliminado', 400);
        }
        
        $medioContacto->restore();
        
        return $this->success($medioContacto, 'Medio de contacto restaurado exitosamente');
    }

    /**
     * Eliminar permanentemente un medio de contacto
     */
    public function forceDestroy($id)
    {
        $medioContacto = MedioContacto::withTrashed()->findOrFail($id);
        
        // Verificar si tiene leads asociados
        if ($medioContacto->leads()->exists()) {
            return $this->error(
                'No se puede eliminar permanentemente este medio de contacto porque tiene leads asociados',
                400
            );
        }
        
        $medioContacto->forceDelete();
        
        return $this->success(null, 'Medio de contacto eliminado permanentemente');
    }

    /**
     * Obtener estadísticas de uso de medios de contacto
     */
    public function estadisticas()
    {
        $estadisticas = MedioContacto::withCount([
            'leads',
            'leads as leads_convertidos_count' => function ($query) {
                $query->where('convertido', true);
            }
        ])->get()->map(function ($medio) {
            return [
                'id' => $medio->id,
                'nombre' => $medio->nombre,
                'icono' => $medio->icono,
                'color' => $medio->color,
                'total_leads' => $medio->leads_count,
                'leads_convertidos' => $medio->leads_convertidos_count,
                'tasa_conversion' => $medio->leads_count > 0 
                    ? round(($medio->leads_convertidos_count / $medio->leads_count) * 100, 2) 
                    : 0,
            ];
        });

        return $this->success($estadisticas);
    }
}
