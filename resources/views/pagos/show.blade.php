@extends('layouts.app')

@section('title', 'Detalles del Pago - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pagos.css') }}">
@endpush

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-money-bill"></i> Pago: {{ $pago->lead->nombre_completo }}</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('pagos.edit', $pago) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Editar
        </a>
        <a href="{{ route('pagos.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Información del Cliente</h5>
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
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Información del Viaje</h5>
            </div>
            <div class="card-body">
                <p><strong>Destino:</strong> {{ $pago->viaje->destino }}</p>
                <p><strong>Fecha Inicio:</strong> {{ $pago->viaje->fecha_inicio->format('d/m/Y') }}</p>
                <p><strong>Fecha Fin:</strong> {{ $pago->viaje->fecha_fin->format('d/m/Y') }}</p>
                <p><strong>Costo Total:</strong> ${{ number_format($pago->viaje->costo_por_persona, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Detalles de Pagos</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <td><strong>Cuota de Reserva:</strong></td>
                        <td>${{ number_format($pago->cuota_reserva, 0, ',', '.') }}</td>
                        <td>
                            @if ($pago->fecha_pago_reserva)
                                <small class="text-muted">{{ $pago->fecha_pago_reserva->format('d/m/Y') }}</small>
                            @else
                                <small class="text-muted">Pendiente</small>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Segundo Pago (50%):</strong></td>
                        <td>${{ number_format($pago->segundo_pago, 0, ',', '.') }}</td>
                        <td>
                            @if ($pago->fecha_segundo_pago)
                                <small class="text-muted">{{ $pago->fecha_segundo_pago->format('d/m/Y') }}</small>
                            @else
                                <small class="text-muted">Pendiente</small>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Saldo Final:</strong></td>
                        <td>${{ number_format($pago->saldo_final, 0, ',', '.') }}</td>
                        <td>
                            @if ($pago->fecha_saldo)
                                <small class="text-muted">{{ $pago->fecha_saldo->format('d/m/Y') }}</small>
                            @else
                                <small class="text-muted">Pendiente</small>
                            @endif
                        </td>
                    </tr>
                    <tr style="border-top: 2px solid #dee2e6;">
                        <td><strong>Total Pagado:</strong></td>
                        <td><strong>${{ number_format($pago->total_pagado, 0, ',', '.') }}</strong></td>
                        <td>
                            <span class="badge bg-{{ $pago->estado_pago == 'Pagado' ? 'success' : ($pago->estado_pago == 'Atrasado' ? 'danger' : 'warning') }}">
                                {{ $pago->estado_pago }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

@if ($pago->notas)
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Notas</h5>
                </div>
                <div class="card-body">
                    {{ $pago->notas }}
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
