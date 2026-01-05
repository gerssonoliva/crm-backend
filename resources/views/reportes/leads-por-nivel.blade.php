@extends('reportes.layout')

@section('title', 'Reporte de Leads por Nivel')
@section('header', 'Reporte de Leads por Nivel CRM')

@section('content')
<!-- Resumen -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h3 class="text-primary">{{ $resumen['total_leads'] }}</h3>
                <p class="text-muted mb-0">Total Leads Activos</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h3 class="text-success">S/ {{ number_format($resumen['valor_total'], 2) }}</h3>
                <p class="text-muted mb-0">Valor Estimado Total</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h3 class="text-info">{{ $resumen['probabilidad_promedio'] }}%</h3>
                <p class="text-muted mb-0">Probabilidad Promedio</p>
            </div>
        </div>
    </div>
</div>

<!-- Embudo Visual -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Embudo de Ventas</h5>
    </div>
    <div class="card-body">
        @foreach($niveles as $nivel)
        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0" style="color: {{ $nivel->color }}">
                    <i class="fas fa-circle me-2"></i>{{ $nivel->nombre }}
                </h6>
                <span class="badge" style="background-color: {{ $nivel->color }}">
                    {{ $nivel->total_leads }} leads | S/ {{ number_format($nivel->valor_total, 2) }}
                </span>
            </div>
            <div class="progress" style="height: 30px;">
                <div class="progress-bar" 
                     role="progressbar" 
                     style="width: {{ $nivel->porcentaje }}%; background-color: {{ $nivel->color }}"
                     aria-valuenow="{{ $nivel->porcentaje }}" 
                     aria-valuemin="0" 
                     aria-valuemax="100">
                    {{ $nivel->porcentaje }}%
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Detalles por Nivel -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Detalle por Nivel</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nivel</th>
                        <th class="text-center">Cantidad</th>
                        <th class="text-center">% del Total</th>
                        <th class="text-end">Valor Estimado</th>
                        <th class="text-center">Prob. Promedio</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($niveles as $nivel)
                    <tr>
                        <td>
                            <i class="fas fa-circle me-2" style="color: {{ $nivel->color }}"></i>
                            <strong>{{ $nivel->nombre }}</strong>
                        </td>
                        <td class="text-center">{{ $nivel->total_leads }}</td>
                        <td class="text-center">{{ $nivel->porcentaje }}%</td>
                        <td class="text-end text-success">S/ {{ number_format($nivel->valor_total, 2) }}</td>
                        <td class="text-center">{{ round($nivel->probabilidad_promedio) }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Gráfico Circular -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Distribución de Leads</h5>
    </div>
    <div class="card-body">
        <canvas id="chartNiveles" height="100"></canvas>
    </div>
</div>
@endsection

@section('scripts')
<script>
const ctx = document.getElementById('chartNiveles');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($niveles->pluck('nombre')) !!},
        datasets: [{
            data: {!! json_encode($niveles->pluck('total_leads')) !!},
            backgroundColor: {!! json_encode($niveles->pluck('color')) !!},
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'right',
            }
        }
    }
});
</script>
@endsection
