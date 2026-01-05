@extends('reportes.layout')

@section('title', 'Dashboard de Reportes')
@section('header', 'Dashboard de Reportes CRM')

@section('content')
<div class="row print-hide">
    <div class="col-md-12 mb-4">
        <h3><i class="fas fa-filter me-2"></i>Selecciona un Reporte</h3>
    </div>

    <!-- Reporte por Producto/Servicio -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-box text-primary me-2"></i>
                    Productos y Servicios
                </h5>
                <p class="card-text text-muted">
                    Análisis de ventas por producto y servicio contratado
                </p>
                <a href="{{ route('reportes.productos-servicios') }}" class="btn btn-primary">
                    Ver Reporte <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Reporte por Usuario -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-users text-success me-2"></i>
                    Desempeño por Usuario
                </h5>
                <p class="card-text text-muted">
                    Rendimiento de ventas por colaborador
                </p>
                <a href="{{ route('reportes.usuarios') }}" class="btn btn-success">
                    Ver Reporte <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Reporte de Ingresos -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-dollar-sign text-warning me-2"></i>
                    Ingresos
                </h5>
                <p class="card-text text-muted">
                    Análisis de ingresos por ventas concretadas
                </p>
                <a href="{{ route('reportes.ingresos') }}" class="btn btn-warning text-white">
                    Ver Reporte <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Reporte de Leads por Nivel -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-filter text-info me-2"></i>
                    Leads por Nivel
                </h5>
                <p class="card-text text-muted">
                    Distribución de leads en el embudo de ventas
                </p>
                <a href="{{ route('reportes.leads-por-nivel') }}" class="btn btn-info text-white">
                    Ver Reporte <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Reporte de Campañas -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-bullhorn text-danger me-2"></i>
                    Campañas
                </h5>
                <p class="card-text text-muted">
                    Métricas y ROI de campañas de marketing
                </p>
                <a href="{{ route('reportes.campanas') }}" class="btn btn-danger">
                    Ver Reporte <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Reporte Consolidado -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-chart-pie text-secondary me-2"></i>
                    Reporte Consolidado
                </h5>
                <p class="card-text text-muted">
                    Vista general de todos los indicadores
                </p>
                <a href="{{ route('reportes.consolidado') }}" class="btn btn-secondary">
                    Ver Reporte <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
