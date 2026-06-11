@extends('layouts.app')

@section('title', 'Documentos - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/documentos.css') }}">
@endpush

@section('content')
<div class="doc-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-file-alt me-2"></i> Gestión de Documentos</h2>
        </div>
        <div>
            <a href="{{ route('documentos.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nuevo Documento
            </a>
        </div>
    </div>
</div>

<div class="doc-card">
    <div class="card-body">
        @if ($documentos->count() > 0)
            <div class="table-responsive">
                <table class="doc-table">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Viaje</th>
                            <th>Tipo</th>
                            <th>Estado</th>
                            <th>Fecha Entrega</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($documentos as $doc)
                            <tr>
                                <td><span class="client-name">{{ $doc->lead->nombre_completo }}</span></td>
                                <td>{{ $doc->viaje->destino }}</td>
                                <td>{{ $doc->tipo_documento ?? 'N/A' }}</td>
                                <td>
                                    @php
                                        $badgeClass = match($doc->estado_documento) {
                                            'Entregado' => 'success',
                                            'Pendiente' => 'warning',
                                            'Falta' => 'danger',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badgeClass }}">{{ $doc->estado_documento }}</span>
                                </td>
                                <td>{{ $doc->fecha_entrega ? $doc->fecha_entrega->format('d/m/Y') : '-' }}</td>
                                <td class="text-end">
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="{{ route('documentos.show', $doc) }}" class="btn-ocean-sm" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('documentos.edit', $doc) }}" class="btn-ocean-sm btn-ocean-sm-warning" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('documentos.destroy', $doc) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Está seguro de eliminar este documento?')">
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

            <div class="doc-pagination d-flex justify-content-center">
                {{ $documentos->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-file-alt" style="font-size:2.5rem; color:rgba(0,180,216,0.25); margin-bottom:1rem; display:block;"></i>
                <p style="color:#5a7d9a; margin-bottom:1rem;">No hay documentos registrados aún.</p>
                <a href="{{ route('documentos.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Crear primer documento
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
