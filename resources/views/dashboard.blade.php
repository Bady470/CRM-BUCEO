@extends('layouts.app')

@section('title', 'Dashboard - CRM Buceo')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4"><i class="fas fa-chart-line"></i> Dashboard</h2>
    </div>
</div>

<!-- KPIs Row 1 -->
<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0">Total de Leads</p>
                        <h3 class="mb-0">{{ $totalLeads }}</h3>
                    </div>
                    <i class="fas fa-users fa-3x text-primary" style="opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0">Leads Inscritos</p>
                        <h3 class="mb-0 text-success">{{ $leadsInscritos }}</h3>
                    </div>
                    <i class="fas fa-check-circle fa-3x text-success" style="opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0">Leads Calientes</p>
                        <h3 class="mb-0 text-danger">{{ $leadsCalientes }}</h3>
                    </div>
                    <i class="fas fa-fire fa-3x text-danger" style="opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0">Total Recaudado</p>
                        <h3 class="mb-0 text-info">${{ number_format($totalRecaudado, 0, ',', '.') }}</h3>
                    </div>
                    <i class="fas fa-money-bill-wave fa-3x text-info" style="opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- KPIs Row 2 -->
<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0">Viajes Activos</p>
                        <h3 class="mb-0">{{ $viajesActivos }}</h3>
                    </div>
                    <i class="fas fa-plane fa-3x text-warning" style="opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0">Pagos Pendientes</p>
                        <h3 class="mb-0 text-warning">{{ $pagosPendientes }}</h3>
                    </div>
                    <i class="fas fa-exclamation-circle fa-3x text-warning" style="opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Distribución de Leads por Estado</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tbody>
                        <tr>
                            <td>
                                <span class="badge badge-inscrito">Inscrito</span>
                            </td>
                            <td class="text-end">{{ $distribucionEstados['Inscrito'] }} ({{ $totalLeads > 0 ? round(($distribucionEstados['Inscrito'] / $totalLeads) * 100, 1) : 0 }}%)</td>
                        </tr>
                        <tr>
                            <td>
                                <span class="badge badge-caliente">Caliente</span>
                            </td>
                            <td class="text-end">{{ $distribucionEstados['Caliente'] }} ({{ $totalLeads > 0 ? round(($distribucionEstados['Caliente'] / $totalLeads) * 100, 1) : 0 }}%)</td>
                        </tr>
                        <tr>
                            <td>
                                <span class="badge badge-tibio">Tibio</span>
                            </td>
                            <td class="text-end">{{ $distribucionEstados['Tibio'] }} ({{ $totalLeads > 0 ? round(($distribucionEstados['Tibio'] / $totalLeads) * 100, 1) : 0 }}%)</td>
                        </tr>
                        <tr>
                            <td>
                                <span class="badge badge-frio">Frío</span>
                            </td>
                            <td class="text-end">{{ $distribucionEstados['Frío'] }} ({{ $totalLeads > 0 ? round(($distribucionEstados['Frío'] / $totalLeads) * 100, 1) : 0 }}%)</td>
                        </tr>
                        <tr>
                            <td>
                                <span class="badge badge-descartado">Descartado</span>
                            </td>
                            <td class="text-end">{{ $distribucionEstados['Descartado'] }} ({{ $totalLeads > 0 ? round(($distribucionEstados['Descartado'] / $totalLeads) * 100, 1) : 0 }}%)</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Pagos Pendientes Detallados -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                <h5 class="mb-0">Pagos Pendientes Recientes</h5>
                <a href="{{ route('pagos.index', ['estado' => 'Pendiente']) }}" class="btn btn-sm btn-warning mt-1 mt-md-0">
                    Ver todos los pagos pendientes
                </a>
            </div>
            <div class="card-body">
                @if ($pagosPendientesDetalle->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Total pasaje</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pagosPendientesDetalle as $pago)
                                    <tr>
                                        <td>{{ $pago->lead->nombre_completo }}</td>
                                        <td>${{ number_format($pago->total_pasaje, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge bg-warning">{{ $pago->estado_pago }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">No hay pagos pendientes en este momento.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Viajes Próximos -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Viajes Próximos</h5>
            </div>
            <div class="card-body">
                @if ($viajes->count() > 0)
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Destino</th>
                                <th>Fecha Inicio</th>
                                <th>Fecha Fin</th>
                                <th>Cupos Disponibles</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($viajes as $viaje)
                                <tr>
                                    <td>{{ $viaje->destino }}</td>
                                    <td>{{ $viaje->fecha_inicio->format('d/m/Y') }}</td>
                                    <td>{{ $viaje->fecha_fin->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $viaje->cupos_disponibles }}/{{ $viaje->cupos_totales }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $viaje->estado }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('viajes.show', $viaje) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">No hay viajes registrados.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
