@extends('layouts.app')

@section('title', 'Dashboard - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')

{{-- ── Header ──────────────────────────────────────────────── --}}
<div class="dash-header">
    <div>
        <h2><i class="fas fa-water me-2" style="color:#00b4d8;"></i>Dashboard</h2>
        <p class="dash-subtitle">CRM Buceo — visión general de operaciones</p>
    </div>
</div>

{{-- ── KPI Row 1 ────────────────────────────────────────────── --}}
<div class="row g-3">
    <div class="col-6 col-md-3">
        <div class="kpi-card kpi-primary">
            <p class="kpi-label">Total de Leads</p>
            <p class="kpi-value">{{ $totalLeads }}</p>
            <i class="fas fa-users kpi-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card kpi-success">
            <p class="kpi-label">Leads Inscritos</p>
            <p class="kpi-value">{{ $leadsInscritos }}</p>
            <i class="fas fa-check-circle kpi-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card kpi-danger">
            <p class="kpi-label">Leads Calientes</p>
            <p class="kpi-value">{{ $leadsCalientes }}</p>
            <i class="fas fa-fire kpi-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card kpi-info">
            <p class="kpi-label">Total Recaudado</p>
            <p class="kpi-value">${{ number_format($totalRecaudado, 0, ',', '.') }}</p>
            <i class="fas fa-money-bill-wave kpi-icon"></i>
        </div>
    </div>
</div>

{{-- ── KPI Row 2 + Distribution ─────────────────────────────── --}}
<div class="row g-3 section-gap">
    <div class="col-6 col-md-3">
        <div class="kpi-card kpi-warning">
            <p class="kpi-label">Viajes Activos</p>
            <p class="kpi-value">{{ $viajesActivos }}</p>
            <i class="fas fa-anchor kpi-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card kpi-warning" style="border-top-color:#ff6b35; color:#ff6b35;">
            <p class="kpi-label">Pagos Pendientes</p>
            <p class="kpi-value">{{ $pagosPendientes }}</p>
            <i class="fas fa-exclamation-circle kpi-icon"></i>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <h5>Distribución por Estado</h5>
            </div>
            <div class="dash-card-body">
                @php
                    $estados = [
                        ['key' => 'Inscrito',   'class' => 'badge-inscrito',   'color' => '#2ec4b6'],
                        ['key' => 'Caliente',   'class' => 'badge-caliente',   'color' => '#ff6b35'],
                        ['key' => 'Tibio',      'class' => 'badge-tibio',      'color' => '#ffd166'],
                        ['key' => 'Frío',       'class' => 'badge-frio',       'color' => '#00b4d8'],
                        ['key' => 'Descartado', 'class' => 'badge-descartado', 'color' => '#4d7a90'],
                    ];
                @endphp
                <table class="dist-table w-100">
                    @foreach ($estados as $e)
                        @php
                            $count = $distribucionEstados[$e['key']];
                            $pct   = $totalLeads > 0 ? round(($count / $totalLeads) * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td style="width:90px;">
                                <span class="status-badge {{ $e['class'] }}">{{ $e['key'] }}</span>
                            </td>
                            <td>
                                <div class="dist-bar-wrap">
                                    <div class="dist-bar-track">
                                        <div class="dist-bar-fill" style="width:{{ $pct }}%; background:{{ $e['color'] }};"></div>
                                    </div>
                                    <span class="dist-count">{{ $count }}</span>
                                    <span class="dist-pct">{{ $pct }}%</span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ── Pagos Pendientes ─────────────────────────────────────── --}}
<div class="row section-gap">
    <div class="col-12">
        <div class="dash-card">
            <div class="dash-card-header">
                <h5><i class="fas fa-exclamation-triangle me-1" style="color:#ffd166;"></i> Pagos Pendientes Recientes</h5>
                <a href="{{ route('pagos.index', ['estado' => 'Pendiente']) }}" class="btn-ocean btn-ocean-warning">
                    Ver todos <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="dash-card-body table-body">
                @if ($pagosPendientesDetalle->isNotEmpty())
                    <div class="table-responsive">
                        <table class="dash-table">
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
                                        <td>
                                            <span style="color:#e0f0ff; font-weight:500;">{{ $pago->lead->nombre_completo }}</span>
                                        </td>
                                        <td style="font-weight:700; color:#ffd166;">
                                            ${{ number_format($pago->total_pasaje, 0, ',', '.') }}
                                        </td>
                                        <td>
                                            <span class="status-badge badge-pending">{{ $pago->estado_pago }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-check-circle" style="color:#2ec4b6;"></i>
                        Sin pagos pendientes
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ── Viajes Próximos ──────────────────────────────────────── --}}
<div class="row section-gap" style="margin-bottom: 2rem;">
    <div class="col-12">
        <div class="dash-card">
            <div class="dash-card-header">
                <h5><i class="fas fa-anchor me-1" style="color:#00b4d8;"></i> Viajes Próximos</h5>
            </div>
            <div class="dash-card-body table-body">
                @if ($viajes->count() > 0)
                    <div class="table-responsive">
                        <table class="dash-table">
                            <thead>
                                <tr>
                                    <th>Destino</th>
                                    <th>Inicio</th>
                                    <th>Fin</th>
                                    <th>Cupos</th>
                                    <th>Estado</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($viajes as $viaje)
                                    <tr>
                                        <td style="font-weight:600; color:#e0f0ff;">
                                            <i class="fas fa-map-marker-alt me-1" style="color:#00b4d8; font-size:0.75rem;"></i>
                                            {{ $viaje->destino }}
                                        </td>
                                        <td>{{ $viaje->fecha_inicio->format('d/m/Y') }}</td>
                                        <td>{{ $viaje->fecha_fin->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="cupos-pill">
                                                {{ $viaje->cupos_disponibles }}<span style="opacity:.5;">/</span>{{ $viaje->cupos_totales }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="status-badge" style="background:rgba(0,180,216,0.12); color:#90e0ef; border:1px solid rgba(0,180,216,0.25);">
                                                {{ $viaje->estado }}
                                            </span>
                                        </td>
                                        <td style="text-align:right; padding-right:1rem;">
                                            <a href="{{ route('viajes.show', $viaje) }}" class="btn-ocean btn-icon" title="Ver viaje">
                                                <i class="fas fa-eye" style="font-size:0.8rem;"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-ship"></i>
                        No hay viajes registrados
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

