@extends('layouts.app')

@section('title', 'Detalles del Lead - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/leads.css') }}">
@endpush

@section('content')
<div class="leads-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-user me-2"></i> {{ $lead->nombre_completo }}</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('leads.edit', $lead) }}" class="btn btn-primary">
                <i class="fas fa-edit me-1"></i> Editar
            </a>
            <a href="{{ route('leads.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="leads-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-address-card"></i> Información Personal</h5>
            </div>
            <div class="card-body">
                <p><strong>Email:</strong>
                    @if ($lead->email)
                        <a href="mailto:{{ $lead->email }}" style="color:#0ea5e9;">{{ $lead->email }}</a>
                    @else
                        <span class="text-muted">No registrado</span>
                    @endif
                </p>
                <p><strong>Teléfono/WhatsApp:</strong>
                    @if ($lead->telefono)
                        <a href="tel:{{ $lead->telefono }}" style="color:#0ea5e9;">{{ $lead->telefono }}</a>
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
        <div class="leads-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-dharmachakra"></i> Información de Buceo</h5>
            </div>
            <div class="card-body">
                <p><strong>Nivel de Buceo:</strong> {{ $lead->nivel_buceo ?? 'No especificado' }}</p>
                <p><strong>Certificadora:</strong> {{ $lead->certificadora ?? 'No especificada' }}</p>
                <p><strong>Inmersiones:</strong> {{ $lead->num_inmersiones }}</p>
                <p><strong>Equipo Propio:</strong>
                    @if ($lead->equipo_propio)
                        <span class="badge badge-equipo-si">Sí</span>
                    @else
                        <span class="badge badge-equipo-no">No</span>
                    @endif
                </p>
                <p><strong>Tipo de Habitación:</strong> {{ $lead->tipo_habitacion ?? 'No especificada' }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-2">
    <div class="col-md-6">
        <div class="leads-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-chart-simple"></i> Estado CRM</h5>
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
                <span class="badge {{ $badgeClass }}" style="font-size:0.95rem; padding:0.5em 1.2em;">{{ $lead->estado_crm }}</span>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="leads-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-user-friends"></i> Acompañante</h5>
            </div>
            <div class="card-body">
                @if ($lead->tiene_acompanante)
                    <span class="badge badge-acomp-si"><i class="fas fa-check me-1"></i> Sí, tiene acompañante</span>
                @else
                    <span class="badge badge-acomp-no">No tiene acompañante</span>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($lead->notas)
    <div class="row g-3 mt-2">
        <div class="col-12">
            <div class="leads-detail-card">
                <div class="card-header">
                    <h5><i class="fas fa-note-sticky"></i> Notas</h5>
                </div>
                <div class="card-body">
                    {{ $lead->notas }}
                </div>
            </div>
        </div>
    </div>
@endif

<div class="row g-3 mt-2">
    <div class="col-12">
        <div class="leads-detail-card">
            <div class="card-header">
                <h5><i class="fas fa-ship"></i> Viajes Asociados</h5>
            </div>
            <div class="card-body">
                @if ($lead->viajes->count() > 0)
                    <div class="table-responsive">
                        <table class="table-viajes w-100">
                            <thead>
                                <tr>
                                    <th>Destino</th>
                                    <th>Fecha Inicio</th>
                                    <th>Fecha Fin</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($lead->viajes as $viaje)
                                    <tr>
                                        <td><i class="fas fa-map-marker-alt me-1" style="color:#00b4d8;font-size:0.7rem;"></i> {{ $viaje->destino }}</td>
                                        <td>{{ $viaje->fecha_inicio->format('d/m/Y') }}</td>
                                        <td>{{ $viaje->fecha_fin->format('d/m/Y') }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('viajes.show', $viaje) }}" class="btn-ocean-sm" title="Ver viaje">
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
                        <i class="fas fa-ship" style="font-size:2rem; color:rgba(0,180,216,0.2); margin-bottom:0.75rem; display:block;"></i>
                        <p style="color:#5a7d9a; margin-bottom:1rem;">Este lead no está asociado a ningún viaje aún.</p>
                        <a href="{{ route('pagos.create', ['lead_id' => $lead->id]) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-link me-1"></i> Asociar a un viaje
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
