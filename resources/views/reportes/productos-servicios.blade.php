@extends('reportes.layout')

@section('title', 'Reporte de Productos y Servicios')
@section('header', 'Reporte de Productos y Servicios')

@section('filtros')
<div class="card mb-4 print-hide">
    <div class="card-body">
        <form method="GET" action="{{ route('reportes.productos-servicios') }}">
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label">Fecha Inicio</label>
                    <input type="date" name="fecha_inicio" class="form-control" value="{{ request('fecha_inicio') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fecha Fin</label>
                    <input type="date" name="fecha_fin" class="form-control" value="{{ request('fecha_fin') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tipo</label>
                    <select name="tipo" class="form-select">
                        <option value="">Todos</option>
                        <option value="productos" {{ request('tipo') == 'productos' ? 'selected' : '' }}>Productos</option>
                        <option value="servicios" {{ request('tipo') == 'servicios' ? 'selected' : '' }}>Servicios</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-2"></i>Filtrar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('content')
<!-- Resumen -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h3 class="text-primary">{{ $resumen['total_productos'] }}</h3>
                <p class="text-muted mb-0">Productos Vendidos</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h3 class="text-success">{{ $resumen['total_servicios'] }}</h3>
                <p class="text-muted mb-0">Servicios Contratados</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h3 class="text-warning">S/ {{ number_format($resumen['ingreso_total'], 2) }}</h3>
                <p class="text-muted mb-0">Ingresos Totales</p>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de Productos -->
@if(!request('tipo') || request('tipo') == 'productos')
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-box me-2"></i>Productos</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Producto</th>
                        <th class="text-center">Cantidad Vendida</th>
                        <th class="text-end">Ingreso Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $producto)
                    <tr>
                        <td><code>{{ $producto->codigo }}</code></td>
                        <td>{{ $producto->nombre }}</td>
                        <td class="text-center"><strong>{{ $producto->total_vendido }}</strong></td>
                        <td class="text-end text-success"><strong>S/ {{ number_format($producto->ingreso_total, 2) }}</strong></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">No hay datos disponibles</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<!-- Tabla de Servicios -->
@if(!request('tipo') || request('tipo') == 'servicios')
<div class="card">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="fas fa-cogs me-2"></i>Servicios</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Servicio</th>
                        <th class="text-center">Cantidad Contratada</th>
                        <th class="text-end">Ingreso Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($servicios as $servicio)
                    <tr>
                        <td><code>{{ $servicio->codigo }}</code></td>
                        <td>{{ $servicio->nombre }}</td>
                        <td class="text-center"><strong>{{ $servicio->total_contratado }}</strong></td>
                        <td class="text-end text-success"><strong>S/ {{ number_format($servicio->ingreso_total, 2) }}</strong></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">No hay datos disponibles</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection
