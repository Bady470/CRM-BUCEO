@extends('layouts.app')

@section('title', 'Documentos - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/documentos.css') }}">
@endpush

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-file-alt"></i> Gestión de Documentos</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('documentos.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Documento
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if ($documentos->count() > 0)
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Viaje</th>
                        <th>Tipo de Documento</th>
                        <th>Estado</th>
                        <th>Fecha Entrega</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($documentos as $documento)
                        <tr>
                            <td><strong>{{ $documento->lead->nombre_completo }}</strong></td>
                            <td>{{ $documento->viaje->destino }}</td>
                            <td>{{ $documento->tipo_documento ?? 'N/A' }}</td>
                            <td>
                                @php
                                    $badgeClass = match($documento->estado_documento) {
                                        'Entregado' => 'success',
                                        'Pendiente' => 'warning',
                                        'Falta' => 'danger',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge bg-{{ $badgeClass }}">{{ $documento->estado_documento }}</span>
                            </td>
                            <td>{{ $documento->fecha_entrega ? $documento->fecha_entrega->format('d/m/Y') : '-' }}</td>
                            <td>
                                <a href="{{ route('documentos.show', $documento) }}" class="btn btn-sm btn-info" title="Ver">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('documentos.edit', $documento) }}" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('documentos.destroy', $documento) }}" method="POST" style="display:inline;">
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
                {{ $documentos->links() }}
            </div>
        @else
            <p class="text-muted text-center">No hay documentos registrados. <a href="{{ route('documentos.create') }}">Crear uno ahora</a></p>
        @endif
    </div>
</div>
@endsection
