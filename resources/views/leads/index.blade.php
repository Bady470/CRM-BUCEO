@extends('layouts.app')

@section('title', 'Leads - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/leads.css') }}">
@endpush

@section('content')
<div class="leads-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-users me-2"></i> Leads/Clientes</h2>
        </div>
        <div>
            <a href="{{ route('leads.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nuevo Lead
            </a>
        </div>
    </div>
</div>

<div class="leads-card">
    <div class="card-body">
        @if ($leads->count() > 0)
            <div class="table-responsive">
                <table class="leads-table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Contacto</th>
                            <th>Nivel Buceo</th>
                            <th>Estado</th>
                            <th>Inmersiones</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($leads as $lead)
                            <tr>
                                <td><span class="lead-name">{{ $lead->nombre_completo }}</span></td>
                                <td>
                                    <div class="contact-info">
                                        @if ($lead->email)
                                            <a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a><br>
                                        @endif
                                        @if ($lead->telefono)
                                            <a href="tel:{{ $lead->telefono }}">{{ $lead->telefono }}</a>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $lead->nivel_buceo ?? 'N/A' }}</td>
                                <td>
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
                                    <span class="badge {{ $badgeClass }}">{{ $lead->estado_crm }}</span>
                                </td>
                                <td>{{ $lead->num_inmersiones }}</td>
                                <td class="text-end">
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="{{ route('leads.show', $lead) }}" class="btn-ocean-sm" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('leads.edit', $lead) }}" class="btn-ocean-sm btn-ocean-sm-warning" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('leads.destroy', $lead) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Está seguro de eliminar este lead?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-ocean-sm btn-ocean-sm-danger" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="leads-pagination d-flex justify-content-center">
                {{ $leads->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-users" style="font-size: 2.5rem; color: rgba(0,180,216,0.25); margin-bottom: 1rem; display: block;"></i>
                <p style="color: #5a7d9a; margin-bottom: 1rem;">No hay leads registrados aún.</p>
                <a href="{{ route('leads.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Crear primer lead
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
