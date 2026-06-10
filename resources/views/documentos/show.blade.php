@extends('layouts.app')

@section('title', 'Detalles del Documento - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/documentos.css') }}">
@endpush

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-file"></i> Documento: {{ $documento->tipo_documento }}</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('documentos.edit', $documento) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Editar
        </a>
        <a href="{{ route('documentos.index') }}" class="btn btn-secondary">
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
                <p><strong>Nombre:</strong> {{ $documento->lead->nombre_completo }}</p>
                <p><strong>Email:</strong> {{ $documento->lead->email ?? 'N/A' }}</p>
                <p><strong>Teléfono:</strong> {{ $documento->lead->telefono ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Información del Viaje</h5>
            </div>
            <div class="card-body">
                <p><strong>Destino:</strong> {{ $documento->viaje->destino }}</p>
                <p><strong>Fecha Inicio:</strong> {{ $documento->viaje->fecha_inicio->format('d/m/Y') }}</p>
                <p><strong>Fecha Fin:</strong> {{ $documento->viaje->fecha_fin->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Detalles del Documento</h5>
            </div>
            <div class="card-body">
                <p><strong>Tipo de Documento:</strong> {{ $documento->tipo_documento ?? 'No especificado' }}</p>
                <p><strong>Estado:</strong>
                    @php
                        $badgeClass = match($documento->estado_documento) {
                            'Entregado' => 'success',
                            'Pendiente' => 'warning',
                            'Falta' => 'danger',
                            default => 'secondary'
                        };
                    @endphp
                    <span class="badge bg-{{ $badgeClass }}">{{ $documento->estado_documento }}</span>
                </p>
                <p><strong>Fecha de Entrega:</strong> {{ $documento->fecha_entrega ? $documento->fecha_entrega->format('d/m/Y') : 'Pendiente' }}</p>
                @if ($documento->archivo_path)
                    <p><strong>Ruta del Archivo:</strong> {{ $documento->archivo_path }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($documento->notas)
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Notas</h5>
                </div>
                <div class="card-body">
                    {{ $documento->notas }}
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
