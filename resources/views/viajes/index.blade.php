@extends('layouts.app')

@section('title', 'Viajes - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/viajes.css') }}">
@endpush

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-plane"></i> Viajes</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('viajes.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Viaje
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if ($viajes->count() > 0)
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Destino</th>
                        <th>Fecha Inicio</th>
                        <th>Fecha Fin</th>
                        <th>Cupos</th>
                        <th>Costo/Persona</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viajes as $viaje)
                        <tr>
                            <td><strong>{{ $viaje->destino }}</strong></td>
                            <td>{{ $viaje->fecha_inicio->format('d/m/Y') }}</td>
                            <td>{{ $viaje->fecha_fin->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-info">{{ $viaje->cupos_disponibles }}/{{ $viaje->cupos_totales }}</span>
                            </td>
                            <td>${{ number_format($viaje->costo_por_persona, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $viaje->estado }}</span>
                            </td>
                            <td>
                                <a href="{{ route('viajes.show', $viaje) }}" class="btn btn-sm btn-info" title="Ver">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('viajes.edit', $viaje) }}" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('viajes.destroy', $viaje) }}" method="POST" style="display:inline;">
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
                {{ $viajes->links() }}
            </div>
        @else
            <p class="text-muted text-center">No hay viajes registrados. <a href="{{ route('viajes.create') }}">Crear uno ahora</a></p>
        @endif
    </div>
</div>
@endsection
