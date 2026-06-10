@extends('layouts.app')

@section('title', 'Detalles del Viaje - CRM Buceo')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-plane"></i> {{ $viaje->destino }}</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('viajes.edit', $viaje) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Editar
        </a>
        <a href="{{ route('viajes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
</div>

<div class="row">
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/viajes.css') }}">
@endpush
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Información General</h5>
            </div>
            <div class="card-body">
                <p><strong>Destino:</strong> {{ $viaje->destino }}</p>
                <p><strong>Fecha Inicio:</strong> {{ $viaje->fecha_inicio->format('d/m/Y') }}</p>
                <p><strong>Fecha Fin:</strong> {{ $viaje->fecha_fin->format('d/m/Y') }}</p>
                <p><strong>Duración:</strong> {{ $viaje->fecha_fin->diffInDays($viaje->fecha_inicio) }} días</p>
                <p><strong>Estado:</strong> <span class="badge bg-secondary">{{ $viaje->estado }}</span></p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Cupos y Costos</h5>
            </div>
            <div class="card-body">
                <p><strong>Cupos Totales:</strong> {{ $viaje->cupos_totales }}</p>
                <p><strong>Cupos Disponibles:</strong> <span class="badge bg-info">{{ $viaje->cupos_disponibles }}</span></p>
                <p><strong>Cupos Ocupados:</strong> {{ $viaje->cupos_totales - $viaje->cupos_disponibles }}</p>
                <p><strong>Costo por Persona:</strong> ${{ number_format($viaje->costo_por_persona, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Estructura de Pagos</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td><strong>Cuota de Reserva:</strong></td>
                        <td>${{ number_format($viaje->costo_reserva, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Segundo Pago (50%):</strong></td>
                        <td>${{ number_format($viaje->segundo_pago, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Saldo Final:</strong></td>
                        <td>${{ number_format($viaje->saldo_final, 0, ',', '.') }}</td>
                    </tr>
                    <tr style="border-top: 2px solid #dee2e6;">
                        <td><strong>Total por Persona:</strong></td>
                        <td><strong>${{ number_format($viaje->costo_reserva + $viaje->segundo_pago + $viaje->saldo_final, 0, ',', '.') }}</strong></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

@if ($viaje->descripcion)
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Descripción</h5>
                </div>
                <div class="card-body">
                    {{ $viaje->descripcion }}
                </div>
            </div>
        </div>
    </div>
@endif

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Participantes ({{ $viaje->pagos->count() }})</h5>
            </div>
            <div class="card-body">
                @if ($viaje->pagos->count() > 0)
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Teléfono</th>
                                <th>Estado Pago</th>
                                <th>Total Pagado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($viaje->pagos as $pago)
                                <tr>
                                    <td>{{ $pago->lead->nombre_completo }}</td>
                                    <td>{{ $pago->lead->email ?? 'N/A' }}</td>
                                    <td>{{ $pago->lead->telefono ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $pago->estado_pago == 'Pagado' ? 'success' : ($pago->estado_pago == 'Atrasado' ? 'danger' : 'warning') }}">
                                            {{ $pago->estado_pago }}
                                        </span>
                                    </td>
                                    <td>${{ number_format($pago->total_pagado, 0, ',', '.') }}</td>
                                    <td>
                                        <a href="{{ route('pagos.show', $pago) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">No hay participantes registrados para este viaje.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
