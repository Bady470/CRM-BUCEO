@extends('layouts.app')

@section('title', 'Editar Viaje - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/viajes.css') }}">
@endpush

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="fas fa-edit"></i> Editar Viaje: {{ $viaje->destino }}</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('viajes.update', $viaje) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="destino" class="form-label">Destino *</label>
                            <input type="text" class="form-control @error('destino') is-invalid @enderror" 
                                   id="destino" name="destino" value="{{ old('destino', $viaje->destino) }}" required>
                            @error('destino')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fecha_inicio" class="form-label">Fecha de Inicio *</label>
                            <input type="date" class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                   id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio', $viaje->fecha_inicio) }}" required>
                            @error('fecha_inicio')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="fecha_fin" class="form-label">Fecha de Fin *</label>
                            <input type="date" class="form-control @error('fecha_fin') is-invalid @enderror" 
                                   id="fecha_fin" name="fecha_fin" value="{{ old('fecha_fin', $viaje->fecha_fin) }}" required>
                            @error('fecha_fin')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="cupos_totales" class="form-label">Cupos Totales *</label>
                            <input type="number" class="form-control @error('cupos_totales') is-invalid @enderror" 
                                   id="cupos_totales" name="cupos_totales" value="{{ old('cupos_totales', $viaje->cupos_totales) }}" min="1" required>
                            @error('cupos_totales')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="costo_por_persona" class="form-label">Costo por Persona *</label>
                            <input type="number" class="form-control @error('costo_por_persona') is-invalid @enderror" 
                                   id="costo_por_persona" name="costo_por_persona" value="{{ old('costo_por_persona', $viaje->costo_por_persona) }}" min="0" step="0.01" required>
                            @error('costo_por_persona')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="costo_reserva" class="form-label">Cuota de Reserva *</label>
                            <input type="number" class="form-control @error('costo_reserva') is-invalid @enderror" 
                                   id="costo_reserva" name="costo_reserva" value="{{ old('costo_reserva', $viaje->costo_reserva) }}" min="0" step="0.01" required>
                            @error('costo_reserva')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="segundo_pago" class="form-label">Segundo Pago (50%) *</label>
                            <input type="number" class="form-control @error('segundo_pago') is-invalid @enderror" 
                                   id="segundo_pago" name="segundo_pago" value="{{ old('segundo_pago', $viaje->segundo_pago) }}" min="0" step="0.01" required>
                            @error('segundo_pago')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="saldo_final" class="form-label">Saldo Final *</label>
                            <input type="number" class="form-control @error('saldo_final') is-invalid @enderror" 
                                   id="saldo_final" name="saldo_final" value="{{ old('saldo_final', $viaje->saldo_final) }}" min="0" step="0.01" required>
                            @error('saldo_final')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="estado" class="form-label">Estado</label>
                        <select class="form-select @error('estado') is-invalid @enderror" 
                                id="estado" name="estado">
                            <option value="Planificado" {{ old('estado', $viaje->estado) == 'Planificado' ? 'selected' : '' }}>Planificado</option>
                            <option value="Activo" {{ old('estado', $viaje->estado) == 'Activo' ? 'selected' : '' }}>Activo</option>
                            <option value="Completado" {{ old('estado', $viaje->estado) == 'Completado' ? 'selected' : '' }}>Completado</option>
                            <option value="Cancelado" {{ old('estado', $viaje->estado) == 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                        @error('estado')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                  id="descripcion" name="descripcion" rows="4">{{ old('descripcion', $viaje->descripcion) }}</textarea>
                        @error('descripcion')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar Cambios
                        </button>
                        <a href="{{ route('viajes.show', $viaje) }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
