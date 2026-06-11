@extends('layouts.app')

@section('title', 'Detalles del Documento - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/documentos.css') }}">
@endpush

@section('content')
<div class="doc-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-file me-2"></i> Documento: {{ $documento->tipo_documento ?? 'Sin tipo' }}</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('documentos.edit', $documento) }}" class="btn btn-primary">
                <i class="fas fa-edit me-1"></i> Editar
            </a>
            <a href="{{ route('documentos.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="doc-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-address-card"></i> Información del Cliente</h5>
            </div>
            <div class="card-body">
                <p><strong>Nombre:</strong> {{ $documento->lead->nombre_completo }}</p>
                <p><strong>Email:</strong> {{ $documento->lead->email ?? 'N/A' }}</p>
                <p><strong>Teléfono:</strong> {{ $documento->lead->telefono ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="doc-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-ship"></i> Información del Viaje</h5>
            </div>
            <div class="card-body">
                <p><strong>Destino:</strong> {{ $documento->viaje->destino }}</p>
                <p><strong>Fecha Inicio:</strong> {{ $documento->viaje->fecha_inicio->format('d/m/Y') }}</p>
                <p><strong>Fecha Fin:</strong> {{ $documento->viaje->fecha_fin->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-2">
    <div class="col-12">
        <div class="doc-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-file-lines"></i> Detalles del Documento</h5>
            </div>
            <div class="card-body">
                <p><strong>Tipo:</strong> {{ $documento->tipo_documento ?? 'No especificado' }}</p>
                <p><strong>Estado:</strong>
                    @php
                        $badgeClass = match($documento->estado_documento) {
                            'Entregado' => 'success',
                            'Pendiente' => 'warning',
                            'Falta' => 'danger',
                            default => 'secondary'
                        };
                    @endphp
                    <span class="badge bg-{{ $badgeClass }} fs-6">{{ $documento->estado_documento }}</span>
                </p>
                <p><strong>Fecha de Entrega:</strong> {{ $documento->fecha_entrega ? $documento->fecha_entrega->format('d/m/Y') : 'Pendiente' }}</p>
                @if ($documento->archivo_path)
                    <p><strong>Archivo:</strong> <span style="color:#0ea5e9;">{{ $documento->archivo_path }}</span></p>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($documento->notas)
<div class="row g-3 mt-2">
    <div class="col-12">
        <div class="doc-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-note-sticky"></i> Notas</h5>
            </div>
            <div class="card-body">
                {{ $documento->notas }}
            </div>
        </div>
    </div>
</div>
@endif
@endsection
