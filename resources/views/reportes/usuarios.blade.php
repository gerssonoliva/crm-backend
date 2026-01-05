@extends('reportes.layout')

@section('title', 'Reporte por Usuario')
@section('header', 'Reporte de Desempeño por Usuario')

@section('filtros')
<div class="card mb-4 print-hide">
    <div class="card-body">
        <form method="GET" action="{{ route('reportes.usuarios') }}">
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label">Fecha Inicio</label>
                    <input type="date" name="fecha_inicio" class="form-control" value="{{ request('fecha_inicio') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fecha Fin</label>
                    <input type="date" name="fecha_fin" class="form-control" value="{{ request('fecha_fin') }}">
                </div>
                <div class="col-md-4">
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
<!-- Resumen General -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h3 class="text-primary">{{ $resumen['total_usuarios'] }}</h3>
                <p class="text-muted mb-0">Usuarios Activos</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h3 class="text-success">{{ $resumen['total_leads'] }}</h3>
                <p class="text-muted mb-0">Leads Gestionados</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h3 class="text-info">{{ $resumen['total_conversiones'] }}</h3>
                <p class="text-muted mb-0">Conversiones</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h3 class="text-warning">{{ $resumen['tasa_conversion'] }}%</h3>
                <p class="text-muted mb-0">Tasa Conversión</p>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de Usuarios -->
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Desempeño por Colaborador</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th class="text-center">Leads Asignados</th>
                        <th class="text-center">Leads Convertidos</th>
                        <th class="text-center">Tasa Conversión</th>
                        <th class="text-end">Ingresos Generados</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                    <tr>
                        <td>
                            <strong>{{ $usuario->name }}</strong><br>
                            <small class="text-muted">{{ $usuario->email }}</small>
                        </td>
                        <td class="text-center">{{ $usuario->total_leads }}</td>
                        <td class="text-center">
                            <span class="badge bg-success">{{ $usuario->leads_convertidos }}</span>
                        </td>
                        <td class="text-center">
                            <strong class="text-primary">{{ $usuario->tasa_conversion }}%</strong>
                        </td>
                        <td class="text-end text-success">
                            <strong>S/ {{ number_format($usuario->ingresos_generados, 2) }}</strong>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No hay datos disponibles</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Gráfico -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Comparativa de Desempeño</h5>
    </div>
    <div class="card-body">
        <canvas id="chartUsuarios" height="100"></canvas>
    </div>
</div>
@endsection

@section('scripts')
<script>
const ctx = document.getElementById('chartUsuarios');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($usuarios->pluck('name')) !!},
        datasets: [{
            label: 'Leads Asignados',
            data: {!! json_encode($usuarios->pluck('total_leads')) !!},
            backgroundColor: 'rgba(54, 162, 235, 0.5)',
            borderColor: 'rgb(54, 162, 235)',
            borderWidth: 1
        }, {
            label: 'Leads Convertidos',
            data: {!! json_encode($usuarios->pluck('leads_convertidos')) !!},
            backgroundColor: 'rgba(75, 192, 192, 0.5)',
            borderColor: 'rgb(75, 192, 192)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endsection
