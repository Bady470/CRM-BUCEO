@extends('layouts.app')

@section('title', 'Editar Viaje - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/viajes.css') }}">
@endpush

@section('content')
<div class="viajes-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-edit me-2"></i> Editar Viaje: {{ $viaje->destino }}</h2>
        </div>
        <div>
            <a href="{{ route('viajes.show', $viaje) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="viajes-form-card">
            <div class="card-body">
                <form action="{{ route('viajes.update', $viaje) }}" method="POST" class="row g-3">
                    @csrf
                    @method('PUT')

                    <div class="col-12 input-group-icon">
                        <label for="destino" class="form-label">Destino *</label>
                        <i class="fas fa-map-pin"></i>
                        <input type="text" class="form-control form-control-lg @error('destino') is-invalid @enderror"
                               id="destino" name="destino" value="{{ old('destino', $viaje->destino) }}" required>
                        @error('destino')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 input-group-icon">
                        <label for="fecha_inicio" class="form-label">Fecha de Inicio *</label>
                        <i class="fas fa-calendar-day"></i>
                        <input type="date" class="form-control @error('fecha_inicio') is-invalid @enderror"
                               id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio', $viaje->fecha_inicio) }}" required>
                        @error('fecha_inicio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 input-group-icon">
                        <label for="fecha_fin" class="form-label">Fecha de Fin *</label>
                        <i class="fas fa-calendar-check"></i>
                        <input type="date" class="form-control @error('fecha_fin') is-invalid @enderror"
                               id="fecha_fin" name="fecha_fin" value="{{ old('fecha_fin', $viaje->fecha_fin) }}" required>
                        @error('fecha_fin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 input-group-icon">
                        <label for="cupos_totales" class="form-label">Cupos Totales *</label>
                        <i class="fas fa-users"></i>
                        <input type="number" class="form-control @error('cupos_totales') is-invalid @enderror"
                               id="cupos_totales" name="cupos_totales" value="{{ old('cupos_totales', $viaje->cupos_totales) }}" min="1" required>
                        @error('cupos_totales')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 input-group-icon">
                        <label for="costo_por_persona" class="form-label">Costo por Persona *</label>
                        <i class="fas fa-tag"></i>
                        <input type="number" class="form-control @error('costo_por_persona') is-invalid @enderror"
                               id="costo_por_persona" name="costo_por_persona" value="{{ old('costo_por_persona', $viaje->costo_por_persona) }}" min="0" step="0.01" required>
                        @error('costo_por_persona')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 input-group-icon">
                        <label for="costo_reserva" class="form-label">Cuota de Reserva *</label>
                        <i class="fas fa-hand-holding-dollar"></i>
                        <input type="number" class="form-control @error('costo_reserva') is-invalid @enderror"
                               id="costo_reserva" name="costo_reserva" value="{{ old('costo_reserva', $viaje->costo_reserva) }}" min="0" step="0.01" required>
                        @error('costo_reserva')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 input-group-icon">
                        <label for="segundo_pago" class="form-label">Segundo Pago (50%) *</label>
                        <i class="fas fa-credit-card"></i>
                        <input type="number" class="form-control @error('segundo_pago') is-invalid @enderror"
                               id="segundo_pago" name="segundo_pago" value="{{ old('segundo_pago', $viaje->segundo_pago) }}" min="0" step="0.01" required>
                        @error('segundo_pago')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 input-group-icon">
                        <label for="saldo_final" class="form-label">Saldo Final *</label>
                        <i class="fas fa-money-bill"></i>
                        <input type="number" class="form-control @error('saldo_final') is-invalid @enderror"
                               id="saldo_final" name="saldo_final" value="{{ old('saldo_final', $viaje->saldo_final) }}" min="0" step="0.01" required>
                        @error('saldo_final')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 input-group-icon">
                        <label for="estado" class="form-label">Estado</label>
                        <i class="fas fa-flag"></i>
                        <select class="form-select @error('estado') is-invalid @enderror" id="estado" name="estado">
                            <option value="Planificado" {{ old('estado', $viaje->estado) == 'Planificado' ? 'selected' : '' }}>Planificado</option>
                            <option value="Activo" {{ old('estado', $viaje->estado) == 'Activo' ? 'selected' : '' }}>Activo</option>
                            <option value="Completado" {{ old('estado', $viaje->estado) == 'Completado' ? 'selected' : '' }}>Completado</option>
                            <option value="Cancelado" {{ old('estado', $viaje->estado) == 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                        @error('estado')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control @error('descripcion') is-invalid @enderror"
                                  id="descripcion" name="descripcion" rows="4" placeholder="Información adicional del viaje...">{{ old('descripcion', $viaje->descripcion) }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Guardar Cambios
                        </button>
                        <a href="{{ route('viajes.show', $viaje) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="viajes-sidebar-card">
            <h6><i class="fas fa-lightbulb me-1" style="color:#00b4d8;"></i> Editando Viaje</h6>
            <ul>
                <li>Actualiza fechas y costos según sea necesario.</li>
                <li>Cambia el estado según el progreso del viaje.</li>
                <li>Revisa los cupos disponibles antes de guardar.</li>
            </ul>
            <hr>
            <div>
                <label class="form-label" style="font-size:0.78rem; font-weight:600; color:#2c4a6a; text-transform:uppercase; letter-spacing:0.06em;">Creación</label>
                <p style="font-size:0.82rem; color:#5a7d9a; margin:0;">
                    <i class="fas fa-calendar me-1" style="color:#00b4d8;"></i>
                    Creado el {{ $viaje->created_at->format('d/m/Y') }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
