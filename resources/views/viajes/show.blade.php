@extends('layouts.app')

@section('title', 'Detalles del Viaje - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/viajes.css') }}">
@endpush

@section('content')
<div class="viajes-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-plane me-2"></i> {{ $viaje->destino }}</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('viajes.edit', $viaje) }}" class="btn btn-primary">
                <i class="fas fa-edit me-1"></i> Editar
            </a>
            <a href="{{ route('viajes.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="viajes-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-info-circle"></i> Información General</h5>
            </div>
            <div class="card-body">
                <p><strong>Destino:</strong> {{ $viaje->destino }}</p>
                <p><strong>Fecha Inicio:</strong> {{ $viaje->fecha_inicio->format('d/m/Y') }}</p>
                <p><strong>Fecha Fin:</strong> {{ $viaje->fecha_fin->format('d/m/Y') }}</p>
                <p><strong>Duración:</strong> {{ $viaje->fecha_fin->diffInDays($viaje->fecha_inicio) }} días</p>
                <p><strong>Estado:</strong>
                    @php
                        $estadoClass = match($viaje->estado) {
                            'Activo' => 'badge bg-success',
                            'Planificado' => 'badge bg-info',
                            'Completado' => 'badge bg-secondary',
                            'Cancelado' => 'badge bg-danger',
                            default => 'badge bg-secondary'
                        };
                    @endphp
                    <span class="{{ $estadoClass }}">{{ $viaje->estado }}</span>
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="viajes-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-chart-pie"></i> Cupos y Costos</h5>
            </div>
            <div class="card-body">
                <p><strong>Cupos Totales:</strong> {{ $viaje->cupos_totales }}</p>
                <p><strong>Cupos Disponibles:</strong> <span class="badge bg-info">{{ $viaje->cupos_disponibles }}</span></p>
                <p><strong>Cupos Ocupados:</strong> {{ $viaje->cupos_totales - $viaje->cupos_disponibles }}</p>
                <p><strong>Costo por Persona:</strong> <strong style="color:#0ea5e9;">${{ number_format($viaje->costo_por_persona, 0, ',', '.') }}</strong></p>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-2">
    <div class="col-12">
        <div class="viajes-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-coins"></i> Estructura de Pagos</h5>
            </div>
            <div class="card-body">
                <table class="table-pagos w-100">
                    <tr>
                        <td><strong>Cuota de Reserva:</strong></td>
                        <td><strong style="color:#0ea5e9;">${{ number_format($viaje->costo_reserva, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <td><strong>Segundo Pago (50%):</strong></td>
                        <td><strong style="color:#0ea5e9;">${{ number_format($viaje->segundo_pago, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <td><strong>Saldo Final:</strong></td>
                        <td><strong style="color:#0ea5e9;">${{ number_format($viaje->saldo_final, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr style="border-top:2px solid rgba(0,180,216,0.15);">
                        <td><strong>Total por Persona:</strong></td>
                        <td><strong style="color:#0c1e3a; font-size:1.1rem;">${{ number_format($viaje->costo_reserva + $viaje->segundo_pago + $viaje->saldo_final, 0, ',', '.') }}</strong></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

@if ($viaje->descripcion)
<div class="row g-3 mt-2">
    <div class="col-12">
        <div class="viajes-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-align-left"></i> Descripción</h5>
            </div>
            <div class="card-body">
                {{ $viaje->descripcion }}
            </div>
        </div>
    </div>
</div>
@endif

<div class="row g-3 mt-2">
    <div class="col-12">
        <div class="viajes-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-users"></i> Participantes ({{ $viaje->pagos->count() }})</h5>
            </div>
            <div class="card-body">
                @if ($viaje->pagos->count() > 0)
                    <div class="table-responsive">
                        <table class="table-participantes w-100">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Teléfono</th>
                                    <th>Estado Pago</th>
                                    <th>Total Pagado</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($viaje->pagos as $pago)
                                    <tr>
                                        <td>{{ $pago->lead->nombre_completo }}</td>
                                        <td>{{ $pago->lead->email ?? 'N/A' }}</td>
                                        <td>{{ $pago->lead->telefono ?? 'N/A' }}</td>
                                        <td>
                                            @php
                                                $pagoBadge = match($pago->estado_pago) {
                                                    'Pagado' => 'success',
                                                    'Atrasado' => 'danger',
                                                    default => 'warning'
                                                };
                                            @endphp
                                            <span class="badge bg-{{ $pagoBadge }}">{{ $pago->estado_pago }}</span>
                                        </td>
                                        <td><strong style="color:#0ea5e9;">${{ number_format($pago->total_pagado, 0, ',', '.') }}</strong></td>
                                        <td class="text-end">
                                            <a href="{{ route('pagos.show', $pago) }}" class="btn-ocean-sm" title="Ver pago">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div style="text-align:center; padding:1.5rem 0;">
                        <i class="fas fa-users" style="font-size:2rem; color:rgba(0,180,216,0.2); margin-bottom:0.75rem; display:block;"></i>
                        <p style="color:#5a7d9a;">No hay participantes registrados para este viaje.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
