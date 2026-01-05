@extends('reportes.layout')

@section('title', 'Reporte de Ingresos')
@section('header', 'Reporte de Ingresos')

@section('filtros')
<div class="card mb-4 print-hide">
    <div class="card-body">
        <form method="GET" action="{{ route('reportes.ingresos') }}">
            <div class="row">
                <div class="col-md-5">
                    <label class="form-label">Fecha Inicio</label>
                    <input type="date" name="fecha_inicio" class="form-control" value="{{ request('fecha_inicio') }}">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Fecha Fin</label>
                    <input type="date" name="fecha_fin" class="form-control" value="{{ request('fecha_fin') }}">
                </div>
                <div class="col-md-2">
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
<!-- KPIs Principales -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h3 class="text-success">S/ {{ number_format($resumen['ingresos_productos'], 2) }}</h3>
                <p class="text-muted mb-0">Ingresos Productos</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h3 class="text-info">S/ {{ number_format($resumen['ingresos_servicios'], 2) }}</h3>
                <p class="text-muted mb-0">Ingresos Servicios</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h3 class="text-primary">S/ {{ number_format($resumen['ingresos_totales'], 2) }}</h3>
                <p class="text-muted mb-0">Ingresos Totales</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h3 class="text-warning">{{ $resumen['total_ventas'] }}</h3>
                <p class="text-muted mb-0">Ventas Concretadas</p>
            </div>
        </div>
    </div>
</div>

<!-- Desglose Mensual -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Ingresos por Mes</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Mes</th>
                        <th class="text-end">Productos</th>
                        <th class="text-end">Servicios</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ingresosMensuales as $mes)
                    <tr>
                        <td><strong>{{ $mes->mes }}</strong></td>
                        <td class="text-end">S/ {{ number_format($mes->ingresos_productos, 2) }}</td>
                        <td class="text-end">S/ {{ number_format($mes->ingresos_servicios, 2) }}</td>
                        <td class="text-end text-success"><strong>S/ {{ number_format($mes->total, 2) }}</strong></td>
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

<!-- Gráfico de Evolución -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Evolución de Ingresos</h5>
    </div>
    <div class="card-body">
        <canvas id="chartIngresos" height="100"></canvas>
    </div>
</div>
@endsection

@section('scripts')
<script>
const ctx = document.getElementById('chartIngresos');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($ingresosMensuales->pluck('mes')) !!},
        datasets: [{
            label: 'Productos',
            data: {!! json_encode($ingresosMensuales->pluck('ingresos_productos')) !!},
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.4
        }, {
            label: 'Servicios',
            data: {!! json_encode($ingresosMensuales->pluck('ingresos_servicios')) !!},
            borderColor: 'rgb(54, 162, 235)',
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            tension: 0.4
        }, {
            label: 'Total',
            data: {!! json_encode($ingresosMensuales->pluck('total')) !!},
            borderColor: 'rgb(255, 99, 132)',
            backgroundColor: 'rgba(255, 99, 132, 0.2)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'top',
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endsection
