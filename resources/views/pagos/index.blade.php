@extends('layouts.app')

@section('title', 'Pagos - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pagos.css') }}">
@endpush

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-money-bill"></i> Seguimiento de Pagos</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('pagos.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Registrar Pago
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if ($pagos->count() > 0)
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Viaje</th>
                        <th>Cuota Reserva</th>
                        <th>2do Pago</th>
                        <th>Saldo Final</th>
                        <th>Total Pagado</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pagos as $pago)
                        <tr>
                            <td><strong>{{ $pago->lead->nombre_completo }}</strong></td>
                            <td>{{ $pago->viaje->destino }}</td>
                            <td>${{ number_format($pago->cuota_reserva, 0, ',', '.') }}</td>
                            <td>${{ number_format($pago->segundo_pago, 0, ',', '.') }}</td>
                            <td>${{ number_format($pago->saldo_final, 0, ',', '.') }}</td>
                            <td><strong>${{ number_format($pago->total_pagado, 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="badge bg-{{ $pago->estado_pago == 'Pagado' ? 'success' : ($pago->estado_pago == 'Atrasado' ? 'danger' : 'warning') }}">
                                    {{ $pago->estado_pago }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('pagos.show', $pago) }}" class="btn btn-sm btn-info" title="Ver">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('pagos.edit', $pago) }}" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('pagos.destroy', $pago) }}" method="POST" style="display:inline;">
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
                {{ $pagos->links() }}
            </div>
        @else
            <p class="text-muted text-center">No hay pagos registrados. <a href="{{ route('pagos.create') }}">Registrar uno ahora</a></p>
        @endif
    </div>
</div>
@endsection
