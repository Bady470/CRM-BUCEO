@extends('layouts.app')

@section('title', 'Leads - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/leads.css') }}">
@endpush

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-users"></i> Leads/Clientes</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('leads.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Lead
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if ($leads->count() > 0)
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Contacto</th>
                        <th>Nivel Buceo</th>
                        <th>Estado</th>
                        <th>Inmersiones</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($leads as $lead)
                        <tr>
                            <td><strong>{{ $lead->nombre_completo }}</strong></td>
                            <td>
                                <small>
                                    @if ($lead->email)
                                        <a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a><br>
                                    @endif
                                    @if ($lead->telefono)
                                        <a href="tel:{{ $lead->telefono }}">{{ $lead->telefono }}</a>
                                    @endif
                                </small>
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
                            <td>
                                <a href="{{ route('leads.show', $lead) }}" class="btn btn-sm btn-info" title="Ver">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('leads.edit', $lead) }}" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('leads.destroy', $lead) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Eliminar" onclick="return confirm('¿Está seguro?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            <!-- Paginación -->
            <div class="d-flex justify-content-center">
                {{ $leads->links() }}
            </div>
        @else
            <p class="text-muted text-center">No hay leads registrados. <a href="{{ route('leads.create') }}">Crear uno ahora</a></p>
        @endif
    </div>
</div>
@endsection
