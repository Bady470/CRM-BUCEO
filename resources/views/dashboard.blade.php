@extends('layouts.app')

@section('title', 'Dashboard - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <style>
        .page-body {
            position: relative;
            overflow: hidden;
        }
        .page-body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 0% 0%, rgba(0,180,216,0.06) 0%, transparent 60%),
                        radial-gradient(ellipse at 100% 100%, rgba(0,119,182,0.04) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }
        .page-body > *:not(.bg-waves) {
            position: relative;
            z-index: 1;
        }
        .bg-waves {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 80px;
            overflow: hidden;
            z-index: 0;
            pointer-events: none;
            opacity: 0.30;
        }
        .bg-waves .wave-inner {
            position: absolute;
            bottom: 0;
            width: 200%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120'%3E%3Cpath d='M0,60 C200,120 400,0 600,60 C800,120 1000,0 1200,60 L1200,120 L0,120 Z' fill='%2300b4d8'/%3E%3C/svg%3E") repeat-x;
            background-size: 1200px 80px;
            animation: waveSlide 10s linear infinite;
            opacity: 0.10;
        }
        .bg-waves .wave-inner:nth-child(2) {
            animation: waveSlide 7s linear infinite reverse;
            opacity: 0.06;
        }
        @keyframes waveSlide {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .dash-table tbody .client-name {
            font-weight: 500;
            color: #0c1e3a;
        }
        .dash-table tbody .dest-name {
            font-weight: 600;
            color: #0c1e3a;
        }
        .dash-table tbody .dest-name i {
            color: #00b4d8;
            font-size: 0.75rem;
        }
        .badge-trip-status {
            background: rgba(0,180,216,0.10);
            color: #0369a1;
            border: 1px solid rgba(0,180,216,0.20);
        }
        body.dark-mode .dash-table tbody .client-name {
            color: #e0f0ff;
        }
        body.dark-mode .dash-table tbody .dest-name {
            color: #e0f0ff;
        }
        body.dark-mode .badge-trip-status {
            background: rgba(0,180,216,0.12);
            color: #90e0ef;
            border: 1px solid rgba(0,180,216,0.25);
        }
        .kpi-card {
            opacity: 0;
            animation: kpiFadeIn 0.6s ease forwards;
        }
        .kpi-card:nth-child(1) { animation-delay: 0.1s; }
        .kpi-card:nth-child(2) { animation-delay: 0.2s; }
        .kpi-card:nth-child(3) { animation-delay: 0.3s; }
        .kpi-card:nth-child(4) { animation-delay: 0.4s; }
        @keyframes kpiFadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .dash-card {
            opacity: 0;
            animation: cardSlideUp 0.6s ease forwards;
        }
        .row.section-gap .dash-card:nth-child(1) { animation-delay: 0.5s; }
        .row.section-gap .dash-card:nth-child(2) { animation-delay: 0.6s; }
        .row.section-gap + .row.section-gap .dash-card { animation-delay: 0.7s; }
        .row.section-gap + .row.section-gap + .row.section-gap .dash-card { animation-delay: 0.8s; }
        @keyframes cardSlideUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .dash-table tbody tr {
            transition: all 0.25s ease;
        }
        .dash-table tbody tr:hover {
            transform: scale(1.005);
            box-shadow: 0 4px 16px rgba(0,180,216,0.08);
        }
        .dist-bar-fill {
            transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        body.dark-mode .page-body::before {
            background: radial-gradient(ellipse at 0% 0%, rgba(0,180,216,0.06) 0%, transparent 60%),
                        radial-gradient(ellipse at 100% 100%, rgba(56,189,248,0.04) 0%, transparent 50%);
        }
        body.dark-mode .dash-table tbody tr:hover {
            box-shadow: 0 4px 16px rgba(0,180,216,0.12);
        }
    </style>
@endpush

@section('content')

<div class="bg-waves">
    <div class="wave-inner"></div>
    <div class="wave-inner"></div>
</div>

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
            <p class="kpi-value" data-count="{{ $totalLeads }}">0</p>
            <i class="fas fa-users kpi-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card kpi-success">
            <p class="kpi-label">Leads Inscritos</p>
            <p class="kpi-value" data-count="{{ $leadsInscritos }}">0</p>
            <i class="fas fa-check-circle kpi-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card kpi-danger">
            <p class="kpi-label">Leads Calientes</p>
            <p class="kpi-value" data-count="{{ $leadsCalientes }}">0</p>
            <i class="fas fa-fire kpi-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card kpi-info">
            <p class="kpi-label">Total Recaudado</p>
            <p class="kpi-value" data-count="{{ $totalRecaudado }}" data-prefix="$" data-thousands=".">0</p>
            <i class="fas fa-money-bill-wave kpi-icon"></i>
        </div>
    </div>
</div>

{{-- ── KPI Row 2 + Distribution ─────────────────────────────── --}}
<div class="row g-3 section-gap">
    <div class="col-6 col-md-3">
        <div class="kpi-card kpi-warning">
            <p class="kpi-label">Viajes Activos</p>
            <p class="kpi-value" data-count="{{ $viajesActivos }}">0</p>
            <i class="fas fa-anchor kpi-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card" style="border-top-color:#ff6b35; color:#ff6b35;">
            <p class="kpi-label">Pagos Pendientes</p>
            <p class="kpi-value" data-count="{{ $pagosPendientes }}">0</p>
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
                    @foreach ($estados as $i => $e)
                        @php
                            $count = $distribucionEstados[$e['key']];
                            $pct   = $totalLeads > 0 ? round(($count / $totalLeads) * 100, 1) : 0;
                        @endphp
                        <tr style="animation: kpiFadeIn 0.5s ease {{ 0.7 + $i * 0.1 }}s both;">
                            <td style="width:90px;">
                                <span class="status-badge {{ $e['class'] }}">{{ $e['key'] }}</span>
                            </td>
                            <td>
                                <div class="dist-bar-wrap">
                                    <div class="dist-bar-track">
                                        <div class="dist-bar-fill" style="width:0%; background:{{ $e['color'] }};" data-width="{{ $pct }}"></div>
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
                                            <span class="client-name">{{ $pago->lead->nombre_completo }}</span>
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
                                        <td class="dest-name">
                                            <i class="fas fa-map-marker-alt me-1"></i>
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
                                            <span class="status-badge badge-trip-status">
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const count = parseInt(el.dataset.count);
                if (!isNaN(count) && !el.dataset.animated) {
                    el.dataset.animated = '1';
                    const prefix = el.dataset.prefix || '';
                    const thousands = el.dataset.thousands || '';
                    animateCounter(el, count, prefix, thousands);
                }
            }
        });
    }, { threshold: 0.3 });

    document.querySelectorAll('.kpi-value[data-count]').forEach(el => observer.observe(el));

    function animateCounter(el, target, prefix, thousands) {
        const duration = 1200;
        const steps = 40;
        const increment = target / steps;
        let current = 0;
        const stepTime = duration / steps;

        const fmt = (n) => {
            if (thousands) {
                return n.toLocaleString('es-CO');
            }
            return Math.floor(n).toString();
        };
        el.textContent = prefix + fmt(0);

        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            el.textContent = prefix + fmt(current);
        }, stepTime);
    }

    document.querySelectorAll('.dist-bar-fill[data-width]').forEach(bar => {
        const w = parseFloat(bar.dataset.width);
        setTimeout(() => { bar.style.width = w + '%'; }, 400);
    });
});
</script>
@endpush
