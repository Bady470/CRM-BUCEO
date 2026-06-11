@extends('layouts.app')

@section('title', 'Detalles del Pago - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pagos.css') }}">
@endpush

@section('content')
<div class="pagos-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-money-bill me-2"></i> Pago: {{ $pago->lead->nombre_completo }}</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('pagos.edit', $pago) }}" class="btn btn-primary">
                <i class="fas fa-edit me-1"></i> Editar
            </a>
            <a href="{{ route('pagos.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="pagos-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-address-card"></i> Información del Cliente</h5>
            </div>
            <div class="card-body">
                <p><strong>Nombre:</strong> {{ $pago->lead->nombre_completo }}</p>
                <p><strong>Email:</strong> {{ $pago->lead->email ?? 'N/A' }}</p>
                <p><strong>Teléfono:</strong> {{ $pago->lead->telefono ?? 'N/A' }}</p>
                <p><strong>Ciudad:</strong> {{ $pago->lead->ciudad ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="pagos-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-ship"></i> Información del Viaje</h5>
            </div>
            <div class="card-body">
                <p><strong>Destino:</strong> {{ $pago->viaje->destino }}</p>
                <p><strong>Fecha Inicio:</strong> {{ $pago->viaje->fecha_inicio->format('d/m/Y') }}</p>
                <p><strong>Fecha Fin:</strong> {{ $pago->viaje->fecha_fin->format('d/m/Y') }}</p>
                <p><strong>Costo Total:</strong> <strong style="color:#0ea5e9;">${{ number_format($pago->viaje->costo_por_persona, 0, ',', '.') }}</strong></p>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-2">
    <div class="col-12">
        <div class="pagos-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-coins"></i> Detalles de Pagos</h5>
            </div>
            <div class="card-body">
                <table class="table-detalle w-100">
                    <tr>
                        <td style="width:180px;"><strong>Cuota de Reserva:</strong></td>
                        <td><strong style="color:#0ea5e9;">${{ number_format($pago->cuota_reserva, 0, ',', '.') }}</strong></td>
                        <td style="text-align:right;">
                            @if ($pago->fecha_pago_reserva)
                                <small style="color:#5a7d9a;"><i class="fas fa-calendar me-1"></i>{{ $pago->fecha_pago_reserva->format('d/m/Y') }}</small>
                            @else
                                <small style="color:#94a3b8;">Pendiente</small>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Segundo Pago (50%):</strong></td>
                        <td><strong style="color:#0ea5e9;">${{ number_format($pago->segundo_pago, 0, ',', '.') }}</strong></td>
                        <td style="text-align:right;">
                            @if ($pago->fecha_segundo_pago)
                                <small style="color:#5a7d9a;"><i class="fas fa-calendar me-1"></i>{{ $pago->fecha_segundo_pago->format('d/m/Y') }}</small>
                            @else
                                <small style="color:#94a3b8;">Pendiente</small>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Saldo Final:</strong></td>
                        <td><strong style="color:#0ea5e9;">${{ number_format($pago->saldo_final, 0, ',', '.') }}</strong></td>
                        <td style="text-align:right;">
                            @if ($pago->fecha_saldo)
                                <small style="color:#5a7d9a;"><i class="fas fa-calendar me-1"></i>{{ $pago->fecha_saldo->format('d/m/Y') }}</small>
                            @else
                                <small style="color:#94a3b8;">Pendiente</small>
                            @endif
                        </td>
                    </tr>
                    <tr style="border-top:2px solid rgba(0,180,216,0.15);">
                        <td><strong>Total Pagado:</strong></td>
                        <td><strong style="color:#0c1e3a; font-size:1.05rem;">${{ number_format($pago->total_pagado, 0, ',', '.') }}</strong></td>
                        <td style="text-align:right;">
                            @php
                                $badgeClass = match($pago->estado_pago) {
                                    'Pagado' => 'success',
                                    'Atrasado' => 'danger',
                                    default => 'warning'
                                };
                            @endphp
                            <span class="badge bg-{{ $badgeClass }} fs-6">{{ $pago->estado_pago }}</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

@if ($pago->notas)
<div class="row g-3 mt-2">
    <div class="col-12">
        <div class="pagos-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-note-sticky"></i> Notas</h5>
            </div>
            <div class="card-body">
                {{ $pago->notas }}
            </div>
        </div>
    </div>
</div>
@endif
@endsection
