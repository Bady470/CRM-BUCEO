@extends('layouts.app')

@section('title', 'Detalles del Lead - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/leads.css') }}">
@endpush

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-user"></i> {{ $lead->nombre_completo }}</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('leads.edit', $lead) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Editar
        </a>
        <a href="{{ route('leads.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Información Personal</h5>
            </div>
            <div class="card-body">
                <p><strong>Email:</strong> 
                    @if ($lead->email)
                        <a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a>
                    @else
                        <span class="text-muted">No registrado</span>
                    @endif
                </p>
                <p><strong>Teléfono/WhatsApp:</strong> 
                    @if ($lead->telefono)
                        <a href="tel:{{ $lead->telefono }}">{{ $lead->telefono }}</a>
                    @else
                        <span class="text-muted">No registrado</span>
                    @endif
                </p>
                <p><strong>Fecha de Nacimiento:</strong> 
                    {{ $lead->fecha_nacimiento ? $lead->fecha_nacimiento->format('d/m/Y') : 'No registrada' }}
                </p>
                <p><strong>Ciudad:</strong> {{ $lead->ciudad ?? 'No registrada' }}</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Información de Buceo</h5>
            </div>
            <div class="card-body">
                <p><strong>Nivel de Buceo:</strong> {{ $lead->nivel_buceo ?? 'No especificado' }}</p>
                <p><strong>Certificadora:</strong> {{ $lead->certificadora ?? 'No especificada' }}</p>
                <p><strong>Número de Inmersiones:</strong> {{ $lead->num_inmersiones }}</p>
                <p><strong>Equipo Propio:</strong> 
                    @if ($lead->equipo_propio)
                        <span class="badge bg-success">Sí</span>
                    @else
                        <span class="badge bg-danger">No</span>
                    @endif
                </p>
                <p><strong>Tipo de Habitación:</strong> {{ $lead->tipo_habitacion ?? 'No especificada' }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Estado CRM</h5>
            </div>
            <div class="card-body">
                @php
                    $badgeClass = match($lead->estado_crm) {
                        'Inscrito' => 'badge-inscrito',
                        'Caliente' => 'badge-caliente',
                        'Tibio' => 'badge-tibio',
                        'Frío' => 'badge-frio',
                        'Descartado' => 'badge-descartado',
                        default => 'badge-secondary'
                    };
                @endphp
                <p class="mb-0">
                    <span class="badge {{ $badgeClass }} fs-5">{{ $lead->estado_crm }}</span>
                </p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Acompañante</h5>
            </div>
            <div class="card-body">
                @if ($lead->tiene_acompanante)
                    <span class="badge bg-success">Sí, tiene acompañante</span>
                @else
                    <span class="badge bg-secondary">No tiene acompañante</span>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($lead->notas)
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Notas</h5>
                </div>
                <div class="card-body">
                    {{ $lead->notas }}
                </div>
            </div>
        </div>
    </div>
@endif

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Viajes Asociados</h5>
            </div>
            <div class="card-body">
                @if ($lead->viajes->count() > 0)
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Destino</th>
                                <th>Fecha Inicio</th>
                                <th>Fecha Fin</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($lead->viajes as $viaje)
                                <tr>
                                    <td>{{ $viaje->destino }}</td>
                                    <td>{{ $viaje->fecha_inicio->format('d/m/Y') }}</td>
                                    <td>{{ $viaje->fecha_fin->format('d/m/Y') }}</td>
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
                    <p class="text-muted">Este lead no está asociado a ningún viaje aún.</p>
                    <a href="{{ route('pagos.create', ['lead_id' => $lead->id]) }}" class="btn btn-sm btn-primary mt-3">
                        <i class="fas fa-link"></i> Asociar este cliente a un viaje
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
