@extends('layouts.app')

@section('title', 'Dashboard - CRM Buceo')

@push('styles')
<style>
    /* ── Base ─────────────────────────────────────────────── */
    body {
        background-color: #07111f;
        color: #e0f0ff;
        font-family: 'Inter', sans-serif;
    }

    /* ── Page header ──────────────────────────────────────── */
    .dash-header {
        padding: 2rem 0 1.5rem;
        border-bottom: 1px solid rgba(0, 180, 216, 0.15);
        margin-bottom: 2rem;
    }
    .dash-header h2 {
        font-size: 1.6rem;
        font-weight: 700;
        letter-spacing: -0.02em;
        color: #e0f0ff;
        margin: 0;
    }
    .dash-header .dash-subtitle {
        font-size: 0.8rem;
        color: #5aaecc;
        margin-top: 0.25rem;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    /* ── KPI Card ─────────────────────────────────────────── */
    .kpi-card {
        background: linear-gradient(145deg, #0c1e30, #0f2540);
        border: 1px solid rgba(0, 180, 216, 0.12);
        border-top: 2px solid;
        border-radius: 12px;
        padding: 1.4rem 1.5rem;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s ease, border-color 0.2s ease;
        height: 100%;
    }
    .kpi-card:hover {
        transform: translateY(-2px);
    }
    .kpi-card::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 120px; height: 120px;
        border-radius: 50%;
        opacity: 0.06;
        background: currentColor;
    }
    /* accent colors per card */
    .kpi-primary   { border-top-color: #00b4d8; color: #00b4d8; }
    .kpi-success   { border-top-color: #2ec4b6; color: #2ec4b6; }
    .kpi-danger    { border-top-color: #ff6b35; color: #ff6b35; }
    .kpi-info      { border-top-color: #90e0ef; color: #90e0ef; }
    .kpi-warning   { border-top-color: #ffd166; color: #ffd166; }

    .kpi-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #5aaecc;
        margin-bottom: 0.5rem;
    }
    .kpi-value {
        font-size: 2rem;
        font-weight: 800;
        line-height: 1;
        color: #e8f6ff;
        letter-spacing: -0.03em;
    }
    .kpi-icon {
        position: absolute;
        right: 1.2rem;
        bottom: 1rem;
        font-size: 2rem;
        opacity: 0.15;
    }

    /* ── Section cards ────────────────────────────────────── */
    .dash-card {
        background: #0c1e30;
        border: 1px solid rgba(0, 180, 216, 0.1);
        border-radius: 12px;
        overflow: hidden;
    }
    .dash-card-header {
        padding: 1rem 1.4rem;
        border-bottom: 1px solid rgba(0, 180, 216, 0.1);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .dash-card-header h5 {
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #7ecfed;
        margin: 0;
    }
    .dash-card-body {
        padding: 1.2rem 1.4rem;
    }

    /* ── Distribution table ───────────────────────────────── */
    .dist-table td {
        padding: 0.45rem 0;
        border: none;
        font-size: 0.85rem;
        color: #b8d8ea;
    }
    .dist-bar-wrap {
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }
    .dist-bar-track {
        flex: 1;
        background: rgba(255,255,255,0.06);
        border-radius: 99px;
        height: 5px;
        overflow: hidden;
    }
    .dist-bar-fill {
        height: 100%;
        border-radius: 99px;
        transition: width 0.6s ease;
    }
    .dist-count {
        font-weight: 700;
        color: #e0f0ff;
        min-width: 2.2rem;
        text-align: right;
        font-size: 0.85rem;
    }
    .dist-pct {
        min-width: 3rem;
        text-align: right;
        color: #4d9ab5;
        font-size: 0.75rem;
    }

    /* ── Status badges ────────────────────────────────────── */
    .badge-inscrito   { background: rgba(46,196,182,0.18); color: #2ec4b6; border: 1px solid rgba(46,196,182,0.3); }
    .badge-caliente   { background: rgba(255,107,53,0.18); color: #ff6b35; border: 1px solid rgba(255,107,53,0.3); }
    .badge-tibio      { background: rgba(255,209,102,0.18); color: #ffd166; border: 1px solid rgba(255,209,102,0.3); }
    .badge-frio       { background: rgba(0,180,216,0.18); color: #00b4d8; border: 1px solid rgba(0,180,216,0.3); }
    .badge-descartado { background: rgba(100,120,140,0.18); color: #7a9ab0; border: 1px solid rgba(100,120,140,0.3); }
    .status-badge {
        display: inline-block;
        padding: 0.2em 0.7em;
        border-radius: 99px;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.04em;
    }

    /* ── Data tables ──────────────────────────────────────── */
    .dash-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.84rem;
    }
    .dash-table thead th {
        padding: 0.5rem 0.8rem;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #4d9ab5;
        border-bottom: 1px solid rgba(0,180,216,0.12);
        font-weight: 600;
    }
    .dash-table tbody tr {
        border-bottom: 1px solid rgba(255,255,255,0.04);
        transition: background 0.15s;
    }
    .dash-table tbody tr:last-child { border-bottom: none; }
    .dash-table tbody tr:hover { background: rgba(0,180,216,0.05); }
    .dash-table td {
        padding: 0.7rem 0.8rem;
        color: #c5e0ef;
        vertical-align: middle;
    }

    /* ── Cupos pill ───────────────────────────────────────── */
    .cupos-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        background: rgba(0,180,216,0.1);
        border: 1px solid rgba(0,180,216,0.2);
        border-radius: 99px;
        padding: 0.15em 0.65em;
        font-size: 0.78rem;
        color: #90e0ef;
        font-weight: 600;
    }

    /* ── Pending warning badge ────────────────────────────── */
    .badge-pending {
        background: rgba(255,209,102,0.15);
        color: #ffd166;
        border: 1px solid rgba(255,209,102,0.3);
    }

    /* ── Action button ────────────────────────────────────── */
    .btn-ocean {
        background: rgba(0,180,216,0.12);
        border: 1px solid rgba(0,180,216,0.3);
        color: #00b4d8;
        border-radius: 8px;
        padding: 0.3rem 0.85rem;
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.03em;
        text-decoration: none;
        transition: background 0.15s, color 0.15s;
        white-space: nowrap;
    }
    .btn-ocean:hover {
        background: rgba(0,180,216,0.25);
        color: #90e0ef;
    }
    .btn-ocean-warning {
        background: rgba(255,209,102,0.1);
        border: 1px solid rgba(255,209,102,0.3);
        color: #ffd166;
    }
    .btn-ocean-warning:hover {
        background: rgba(255,209,102,0.2);
        color: #ffe08a;
    }
    .btn-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px; height: 28px;
        border-radius: 6px;
    }

    /* ── Empty state ──────────────────────────────────────── */
    .empty-state {
        text-align: center;
        padding: 2.5rem 1rem;
        color: #3a6a80;
        font-size: 0.85rem;
    }
    .empty-state i { font-size: 2rem; margin-bottom: 0.75rem; display: block; opacity: 0.4; }

    /* ── Section spacing ──────────────────────────────────── */
    .section-gap { margin-top: 1.5rem; }
</style>
@endpush

@section('content')

{{-- ── Header ──────────────────────────────────────────────── --}}
<div class="dash-header">
    <h2><i class="fas fa-water me-2" style="color:#00b4d8;"></i>Dashboard</h2>
    <p class="dash-subtitle">CRM Buceo &mdash; visión general de operaciones</p>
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
            <p class="kpi-value" style="font-size:1.5rem;">${{ number_format($totalRecaudado, 0, ',', '.') }}</p>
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
            <div class="dash-card-body" style="padding: 0;">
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
            <div class="dash-card-body" style="padding: 0;">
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