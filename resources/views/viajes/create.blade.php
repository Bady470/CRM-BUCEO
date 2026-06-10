@extends('layouts.app')

@section('title', 'Crear Viaje - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/viajes.css') }}">
@endpush

@section('content')
<div class="viajes-page">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2><i class="fas fa-plane-departure"></i> Crear Nuevo Viaje</h2>
        </div>
    </div>

    <div class="row">
        <div class="viajes-page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="h4 mb-0"><i class="fas fa-plane-departure me-2 text-primary"></i> Crear Nuevo Viaje</h2>
            <small class="text-muted">Registra las fechas, cupos y montos del viaje</small>
        </div>
        <div>
            <a href="{{ route('viajes.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Volver a Viajes
            </a>
        </div>
    </div>
</div>

<div class="viajes-card shadow-sm border-0">
    <div class="card-body p-4">
        <form action="{{ route('viajes.store') }}" method="POST" class="row g-3 viajes-form-enhanced">
            @csrf

            <div class="col-12 col-md-8">
                <div class="mb-3">
                    <label for="destino" class="form-label">Destino *</label>
                    <input type="text" class="form-control form-control-lg @error('destino') is-invalid @enderror" 
                           id="destino" name="destino" value="{{ old('destino') }}" required>
                    @error('destino')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="fecha_inicio" class="form-label">Fecha de Inicio *</label>
                        <input type="date" class="form-control @error('fecha_inicio') is-invalid @enderror" 
                               id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio') }}" required>
                        @error('fecha_inicio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="fecha_fin" class="form-label">Fecha de Fin *</label>
                        <input type="date" class="form-control @error('fecha_fin') is-invalid @enderror" 
                               id="fecha_fin" name="fecha_fin" value="{{ old('fecha_fin') }}" required>
                        @error('fecha_fin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="cupos_totales" class="form-label">Cupos Totales *</label>
                        <input type="number" class="form-control @error('cupos_totales') is-invalid @enderror" 
                               id="cupos_totales" name="cupos_totales" value="{{ old('cupos_totales') }}" min="1" required>
                        <div class="form-text">Los cupos disponibles se calculan automáticamente.</div>
                        @error('cupos_totales')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="cupos_disponibles" class="form-label">Cupos Disponibles</label>
                        <input type="number" class="form-control" id="cupos_disponibles" name="cupos_disponibles" value="{{ old('cupos_disponibles', old('cupos_totales')) }}" min="0" readonly>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="costo_por_persona" class="form-label">Costo por Persona *</label>
                        <input type="number" class="form-control @error('costo_por_persona') is-invalid @enderror" 
                               id="costo_por_persona" name="costo_por_persona" value="{{ old('costo_por_persona') }}" min="0" step="0.01" required>
                        @error('costo_por_persona')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="saldo_final" class="form-label">Saldo Final *</label>
                        <input type="number" class="form-control @error('saldo_final') is-invalid @enderror" id="saldo_final" name="saldo_final" value="{{ old('saldo_final', 0) }}" min="0" step="0.01" required>
                        @error('saldo_final')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="costo_reserva" class="form-label">Cuota de Reserva</label>
                        <input type="number" class="form-control" id="costo_reserva" name="costo_reserva" value="{{ old('costo_reserva', 0) }}" min="0" step="0.01">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="segundo_pago" class="form-label">Segundo Pago</label>
                        <input type="number" class="form-control" id="segundo_pago" name="segundo_pago" value="{{ old('segundo_pago', 0) }}" min="0" step="0.01">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="4">{{ old('descripcion') }}</textarea>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-1"></i> Crear Viaje
                    </button>
                    <a href="{{ route('viajes.index') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-times me-1"></i> Cancelar
                    </a>
                </div>
            </div>

            <aside class="col-12 col-md-4">
                <div class="viajes-sidebar-card border-0 bg-light p-3">
                    <h6 class="mb-2">Consejos</h6>
                    <ul class="ps-3">
                        <li>Agrega imágenes y una descripción atractiva.</li>
                        <li>Verifica fechas y cupos antes de publicar.</li>
                        <li>Define pagos claros para evitar confusiones.</li>
                    </ul>
                    <hr>
                    <div>
                        <label class="form-label">Estado</label>
                        <select class="form-select" name="estado">
                            <option value="Planificado" {{ old('estado') === 'Planificado' ? 'selected' : '' }}>Planificado</option>
                            <option value="Activo" {{ old('estado') === 'Activo' ? 'selected' : '' }}>Activo</option>
                            <option value="Completado" {{ old('estado') === 'Completado' ? 'selected' : '' }}>Completado</option>
                            <option value="Cancelado" {{ old('estado') === 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                    </div>
                </div>
            </aside>
        </form>
    </div>
</div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const cuposTotales = document.getElementById('cupos_totales');
        const cuposDisponibles = document.getElementById('cupos_disponibles');
        if (cuposTotales && cuposDisponibles) {
            cuposDisponibles.value = cuposTotales.value || cuposDisponibles.value || 0;
            cuposTotales.addEventListener('input', function () {
                cuposDisponibles.value = this.value;
            });
        }
    });
</script>

@endsection

