@extends('layouts.app')

@section('title', 'Pagos - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pagos.css') }}">
@endpush

@section('content')
<div class="pagos-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-money-bill me-2"></i> Seguimiento de Pagos</h2>
        </div>
        <div>
            <a href="{{ route('pagos.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Registrar Pago
            </a>
        </div>
    </div>
</div>

<div class="pagos-card">
    <div class="card-body">
        @if ($pagos->count() > 0)
            <div class="table-responsive">
                <table class="pagos-table">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Viaje</th>
                            <th>Cuota Reserva</th>
                            <th>2do Pago</th>
                            <th>Saldo Final</th>
                            <th>Total Pagado</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pagos as $pago)
                            <tr>
                                <td><span class="client-name">{{ $pago->lead->nombre_completo }}</span></td>
                                <td>{{ $pago->viaje->destino }}</td>
                                <td>${{ number_format($pago->cuota_reserva, 0, ',', '.') }}</td>
                                <td>${{ number_format($pago->segundo_pago, 0, ',', '.') }}</td>
                                <td>${{ number_format($pago->saldo_final, 0, ',', '.') }}</td>
                                <td><span class="monto">${{ number_format($pago->total_pagado, 0, ',', '.') }}</span></td>
                                <td>
                                    @php
                                        $pagoBadge = match($pago->estado_pago) {
                                            'Pagado' => 'success',
                                            'Atrasado' => 'danger',
                                            default => 'warning'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $pagoBadge }}">{{ $pago->estado_pago }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="{{ route('pagos.show', $pago) }}" class="btn-ocean-sm" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('pagos.edit', $pago) }}" class="btn-ocean-sm btn-ocean-sm-warning" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('pagos.destroy', $pago) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Está seguro de eliminar este pago?')">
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

            <div class="pagos-pagination d-flex justify-content-center">
                {{ $pagos->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-money-bill-wave" style="font-size:2.5rem; color:rgba(0,180,216,0.25); margin-bottom:1rem; display:block;"></i>
                <p style="color:#5a7d9a; margin-bottom:1rem;">No hay pagos registrados aún.</p>
                <a href="{{ route('pagos.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Registrar primer pago
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
