@extends('layouts.app')

@section('title', 'Editar Pago - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pagos.css') }}">
@endpush

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="fas fa-edit"></i> Editar Pago</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('pagos.update', $pago) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="lead_id" class="form-label">Cliente *</label>
                            <select class="form-select @error('lead_id') is-invalid @enderror" 
                                    id="lead_id" name="lead_id" required>
                                <option value="">Seleccionar cliente...</option>
                                @foreach ($leads as $lead)
                                    <option value="{{ $lead->id }}" {{ old('lead_id', $pago->lead_id) == $lead->id ? 'selected' : '' }}>
                                        {{ $lead->nombre_completo }}
                                    </option>
                                @endforeach
                            </select>
                            @error('lead_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="viaje_id" class="form-label">Viaje *</label>
                            <select class="form-select @error('viaje_id') is-invalid @enderror" 
                                    id="viaje_id" name="viaje_id" required>
                                <option value="">Seleccionar viaje...</option>
                                @foreach ($viajes as $viaje)
                                    <option value="{{ $viaje->id }}" {{ old('viaje_id', $pago->viaje_id) == $viaje->id ? 'selected' : '' }}>
                                        {{ $viaje->destino }} ({{ $viaje->fecha_inicio->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('viaje_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="cuota_reserva" class="form-label">Cuota de Reserva</label>
                            <input type="number" class="form-control @error('cuota_reserva') is-invalid @enderror" 
                                   id="cuota_reserva" name="cuota_reserva" value="{{ old('cuota_reserva', $pago->cuota_reserva) }}" min="0" step="0.01">
                            @error('cuota_reserva')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="segundo_pago" class="form-label">Segundo Pago (50%)</label>
                            <input type="number" class="form-control @error('segundo_pago') is-invalid @enderror" 
                                   id="segundo_pago" name="segundo_pago" value="{{ old('segundo_pago', $pago->segundo_pago) }}" min="0" step="0.01">
                            @error('segundo_pago')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="saldo_final" class="form-label">Saldo Final</label>
                            <input type="number" class="form-control @error('saldo_final') is-invalid @enderror" 
                                   id="saldo_final" name="saldo_final" value="{{ old('saldo_final', $pago->saldo_final) }}" min="0" step="0.01">
                            @error('saldo_final')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="fecha_pago_reserva" class="form-label">Fecha Pago Reserva</label>
                            <input type="date" class="form-control @error('fecha_pago_reserva') is-invalid @enderror" 
                                   id="fecha_pago_reserva" name="fecha_pago_reserva" value="{{ old('fecha_pago_reserva', optional($pago->fecha_pago_reserva)->format('Y-m-d')) }}">
                            @error('fecha_pago_reserva')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="fecha_segundo_pago" class="form-label">Fecha 2do Pago</label>
                            <input type="date" class="form-control @error('fecha_segundo_pago') is-invalid @enderror" 
                                   id="fecha_segundo_pago" name="fecha_segundo_pago" value="{{ old('fecha_segundo_pago', optional($pago->fecha_segundo_pago)->format('Y-m-d')) }}">
                            @error('fecha_segundo_pago')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="fecha_saldo" class="form-label">Fecha Saldo Final</label>
                            <input type="date" class="form-control @error('fecha_saldo') is-invalid @enderror" 
                                   id="fecha_saldo" name="fecha_saldo" value="{{ old('fecha_saldo', optional($pago->fecha_saldo)->format('Y-m-d')) }}">
                            @error('fecha_saldo')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="estado_pago" class="form-label">Estado del Pago</label>
                        <select class="form-select @error('estado_pago') is-invalid @enderror" 
                                id="estado_pago" name="estado_pago">
                            <option value="Pendiente" {{ old('estado_pago', $pago->estado_pago) == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="Pagado" {{ old('estado_pago', $pago->estado_pago) == 'Pagado' ? 'selected' : '' }}>Pagado</option>
                            <option value="Atrasado" {{ old('estado_pago', $pago->estado_pago) == 'Atrasado' ? 'selected' : '' }}>Atrasado</option>
                        </select>
                        @error('estado_pago')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="notas" class="form-label">Notas</label>
                        <textarea class="form-control @error('notas') is-invalid @enderror" 
                                  id="notas" name="notas" rows="3">{{ old('notas', $pago->notas) }}</textarea>
                        @error('notas')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar Cambios
                        </button>
                        <a href="{{ route('pagos.show', $pago) }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
