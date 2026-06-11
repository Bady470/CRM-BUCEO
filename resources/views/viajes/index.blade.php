@extends('layouts.app')

@section('title', 'Viajes - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/viajes.css') }}">
@endpush

@section('content')
<div class="viajes-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-plane me-2"></i> Viajes</h2>
        </div>
        <div>
            <a href="{{ route('viajes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nuevo Viaje
            </a>
        </div>
    </div>
</div>

<div class="viajes-card">
    <div class="card-body">
        @if ($viajes->count() > 0)
            <div class="table-responsive">
                <table class="viajes-table">
                    <thead>
                        <tr>
                            <th>Destino</th>
                            <th>Inicio</th>
                            <th>Fin</th>
                            <th>Cupos</th>
                            <th>Costo/Persona</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($viajes as $viaje)
                            <tr>
                                <td><span class="dest-name"><i class="fas fa-map-marker-alt me-1"></i> {{ $viaje->destino }}</span></td>
                                <td>{{ $viaje->fecha_inicio->format('d/m/Y') }}</td>
                                <td>{{ $viaje->fecha_fin->format('d/m/Y') }}</td>
                                <td>
                                    <span class="cupos-pill">
                                        {{ $viaje->cupos_disponibles }}<span style="opacity:.5;">/</span>{{ $viaje->cupos_totales }}
                                    </span>
                                </td>
                                <td>${{ number_format($viaje->costo_por_persona, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $estadoClass = match($viaje->estado) {
                                            'Activo' => 'badge bg-success',
                                            'Planificado' => 'badge bg-info',
                                            'Completado' => 'badge bg-secondary',
                                            'Cancelado' => 'badge bg-danger',
                                            default => 'badge bg-secondary'
                                        };
                                    @endphp
                                    <span class="{{ $estadoClass }}">{{ $viaje->estado }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="{{ route('viajes.show', $viaje) }}" class="btn-ocean-sm" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('viajes.edit', $viaje) }}" class="btn-ocean-sm btn-ocean-sm-warning" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('viajes.destroy', $viaje) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Está seguro de eliminar este viaje?')">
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

            <div class="viajes-pagination d-flex justify-content-center">
                {{ $viajes->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-ship" style="font-size:2.5rem; color:rgba(0,180,216,0.25); margin-bottom:1rem; display:block;"></i>
                <p style="color:#5a7d9a; margin-bottom:1rem;">No hay viajes registrados aún.</p>
                <a href="{{ route('viajes.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Crear primer viaje
                </a>
            </div>
        @endif
    </div>
</div>

<style>
.cupos-pill {
    display:inline-flex; align-items:center; gap:0.35rem;
    background:rgba(0,180,216,0.08); border:1px solid rgba(0,180,216,0.16);
    border-radius:999px; padding:0.25em 0.7em;
    font-size:0.82rem; color:#0c1e3a; font-weight:700;
}
body.dark-mode .cupos-pill {
    background:rgba(0,180,216,0.14); color:#e2e8f0;
}
</style>
@endsection
