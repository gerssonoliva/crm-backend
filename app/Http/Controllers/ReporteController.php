<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Servicio;
use App\Models\Lead;
use App\Models\Cliente;
use App\Models\User;
use App\Models\NivelCrm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    /**
     * Dashboard de reportes
     */
    public function index()
    {
        return view('reportes.index');
    }

    /**
     * Reporte de productos y servicios
     */
    public function productosServicios(Request $request)
    {
        $query = Cliente::query();

        // Filtros de fecha
        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $query->whereBetween('created_at', [$request->fecha_inicio, $request->fecha_fin]);
        }

        // Productos vendidos
        $productos = Producto::withCount([
            'clientes as total_vendido' => function ($query) use ($request) {
                if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
                    $query->whereBetween('cliente_producto.created_at', [$request->fecha_inicio, $request->fecha_fin]);
                }
            }
        ])
        ->with(['clientes' => function ($query) use ($request) {
            if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
                $query->whereBetween('cliente_producto.created_at', [$request->fecha_inicio, $request->fecha_fin]);
            }
        }])
        ->get()
        ->map(function ($producto) {
            $producto->ingreso_total = $producto->clientes->sum('pivot.total');
            return $producto;
        })
        ->where('total_vendido', '>', 0)
        ->sortByDesc('ingreso_total');

        // Servicios contratados
        $servicios = Servicio::withCount([
            'clientes as total_contratado' => function ($query) use ($request) {
                if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
                    $query->whereBetween('cliente_servicio.created_at', [$request->fecha_inicio, $request->fecha_fin]);
                }
            }
        ])
        ->with(['clientes' => function ($query) use ($request) {
            if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
                $query->whereBetween('cliente_servicio.created_at', [$request->fecha_inicio, $request->fecha_fin]);
            }
        }])
        ->get()
        ->map(function ($servicio) {
            $servicio->ingreso_total = $servicio->clientes->sum('pivot.total');
            return $servicio;
        })
        ->where('total_contratado', '>', 0)
        ->sortByDesc('ingreso_total');

        $resumen = [
            'total_productos' => $productos->sum('total_vendido'),
            'total_servicios' => $servicios->sum('total_contratado'),
            'ingreso_total' => $productos->sum('ingreso_total') + $servicios->sum('ingreso_total'),
        ];

        return view('reportes.productos-servicios', compact('productos', 'servicios', 'resumen'));
    }

    /**
     * Reporte por usuario (colaborador)
     */
    public function usuarios(Request $request)
    {
        $query = User::where('activo', true);

        $usuarios = $query->get()->map(function ($usuario) use ($request) {
            $leadsQuery = $usuario->leadsAsignados();
            
            if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
                $leadsQuery->whereBetween('created_at', [$request->fecha_inicio, $request->fecha_fin]);
            }

            $totalLeads = $leadsQuery->count();
            $leadsConvertidos = $leadsQuery->where('convertido', true)->count();

            // Calcular ingresos generados
            $ingresos = 0;
            $clientesDelUsuario = Cliente::where('usuario_asignado_id', $usuario->id)->get();
            
            foreach ($clientesDelUsuario as $cliente) {
                $ingresos += $cliente->productos->sum('pivot.total');
                $ingresos += $cliente->servicios->sum('pivot.total');
            }

            return (object) [
                'id' => $usuario->id,
                'name' => $usuario->name,
                'email' => $usuario->email,
                'total_leads' => $totalLeads,
                'leads_convertidos' => $leadsConvertidos,
                'tasa_conversion' => $totalLeads > 0 ? round(($leadsConvertidos / $totalLeads) * 100, 2) : 0,
                'ingresos_generados' => $ingresos,
            ];
        })->sortByDesc('ingresos_generados');

        $resumen = [
            'total_usuarios' => $usuarios->count(),
            'total_leads' => $usuarios->sum('total_leads'),
            'total_conversiones' => $usuarios->sum('leads_convertidos'),
            'tasa_conversion' => $usuarios->sum('total_leads') > 0 
                ? round(($usuarios->sum('leads_convertidos') / $usuarios->sum('total_leads')) * 100, 2) 
                : 0,
        ];

        return view('reportes.usuarios', compact('usuarios', 'resumen'));
    }

    /**
     * Reporte de ingresos
     */
    public function ingresos(Request $request)
    {
        // Ingresos por productos
        $ingresosProductos = DB::table('cliente_producto')
            ->when($request->filled('fecha_inicio') && $request->filled('fecha_fin'), function ($query) use ($request) {
                return $query->whereBetween('fecha_contratacion', [$request->fecha_inicio, $request->fecha_fin]);
            })
            ->sum('total');

        // Ingresos por servicios
        $ingresosServicios = DB::table('cliente_servicio')
            ->when($request->filled('fecha_inicio') && $request->filled('fecha_fin'), function ($query) use ($request) {
                return $query->whereBetween('fecha_contratacion', [$request->fecha_inicio, $request->fecha_fin]);
            })
            ->sum('total');

        $resumen = [
            'ingresos_productos' => $ingresosProductos,
            'ingresos_servicios' => $ingresosServicios,
            'ingresos_totales' => $ingresosProductos + $ingresosServicios,
            'total_ventas' => DB::table('cliente_producto')
                ->when($request->filled('fecha_inicio') && $request->filled('fecha_fin'), function ($query) use ($request) {
                    return $query->whereBetween('fecha_contratacion', [$request->fecha_inicio, $request->fecha_fin]);
                })
                ->count() + 
                DB::table('cliente_servicio')
                ->when($request->filled('fecha_inicio') && $request->filled('fecha_fin'), function ($query) use ($request) {
                    return $query->whereBetween('fecha_contratacion', [$request->fecha_inicio, $request->fecha_fin]);
                })
                ->count(),
        ];

        // Ingresos mensuales
        $ingresosMensuales = collect();
        
        $mesesProductos = DB::table('cliente_producto')
            ->select(
                DB::raw('YEAR(fecha_contratacion) as year'),
                DB::raw('MONTH(fecha_contratacion) as month'),
                DB::raw('SUM(total) as total')
            )
            ->when($request->filled('fecha_inicio') && $request->filled('fecha_fin'), function ($query) use ($request) {
                return $query->whereBetween('fecha_contratacion', [$request->fecha_inicio, $request->fecha_fin]);
            })
            ->groupBy('year', 'month')
            ->get()
            ->keyBy(function ($item) {
                return $item->year . '-' . str_pad($item->month, 2, '0', STR_PAD_LEFT);
            });

        $mesesServicios = DB::table('cliente_servicio')
            ->select(
                DB::raw('YEAR(fecha_contratacion) as year'),
                DB::raw('MONTH(fecha_contratacion) as month'),
                DB::raw('SUM(total) as total')
            )
            ->when($request->filled('fecha_inicio') && $request->filled('fecha_fin'), function ($query) use ($request) {
                return $query->whereBetween('fecha_contratacion', [$request->fecha_inicio, $request->fecha_fin]);
            })
            ->groupBy('year', 'month')
            ->get()
            ->keyBy(function ($item) {
                return $item->year . '-' . str_pad($item->month, 2, '0', STR_PAD_LEFT);
            });

        // Combinar meses
        $todosLosMeses = $mesesProductos->keys()->merge($mesesServicios->keys())->unique()->sort();

        $ingresosMensuales = $todosLosMeses->map(function ($key) use ($mesesProductos, $mesesServicios) {
            $ingresosProds = $mesesProductos->get($key)->total ?? 0;
            $ingresosServs = $mesesServicios->get($key)->total ?? 0;

            [$year, $month] = explode('-', $key);
            $nombreMes = \Carbon\Carbon::create($year, $month)->locale('es')->translatedFormat('F Y');

            return (object) [
                'mes' => ucfirst($nombreMes),
                'ingresos_productos' => $ingresosProds,
                'ingresos_servicios' => $ingresosServs,
                'total' => $ingresosProds + $ingresosServs,
            ];
        });

        return view('reportes.ingresos', compact('resumen', 'ingresosMensuales'));
    }

    /**
     * Reporte de leads por nivel
     */
    public function leadsPorNivel(Request $request)
    {
        $totalLeads = Lead::where('convertido', false)->count();
        $valorTotal = Lead::where('convertido', false)->sum('valor_estimado');

        $niveles = NivelCrm::activos()
            ->get()
            ->map(function ($nivel) use ($totalLeads) {
                $leadsEnNivel = Lead::where('nivel_crm_id', $nivel->id)
                    ->where('convertido', false)
                    ->get();

                return (object) [
                    'nombre' => $nivel->nombre,
                    'color' => $nivel->color,
                    'total_leads' => $leadsEnNivel->count(),
                    'porcentaje' => $totalLeads > 0 ? round(($leadsEnNivel->count() / $totalLeads) * 100, 2) : 0,
                    'valor_total' => $leadsEnNivel->sum('valor_estimado'),
                    'probabilidad_promedio' => $leadsEnNivel->avg('probabilidad') ?? 0,
                ];
            });

        $resumen = [
            'total_leads' => $totalLeads,
            'valor_total' => $valorTotal,
            'probabilidad_promedio' => Lead::where('convertido', false)->avg('probabilidad') ?? 0,
        ];

        return view('reportes.leads-por-nivel', compact('niveles', 'resumen'));
    }
}
