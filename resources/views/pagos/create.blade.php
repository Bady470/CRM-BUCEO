@extends('layouts.app')

@section('title', 'Registrar Pago - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pagos.css') }}">
@endpush

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="fas fa-money-bill-wave"></i> Registrar Nuevo Pago</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('pagos.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="lead_id" class="form-label">Cliente *</label>
                            <select class="form-select @error('lead_id') is-invalid @enderror" 
                                    id="lead_id" name="lead_id" required>
                                <option value="">Seleccionar cliente...</option>
                                @foreach ($leads as $lead)
                                    <option value="{{ $lead->id }}" {{ old('lead_id', $selectedLeadId ?? null) == $lead->id ? 'selected' : '' }}>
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
                                    <option value="{{ $viaje->id }}" 
                                            data-cuota="{{ $viaje->costo_reserva }}" 
                                            data-segundo="{{ $viaje->segundo_pago }}" 
                                            data-saldo="{{ $viaje->saldo_final }}"
                                            {{ old('viaje_id') == $viaje->id ? 'selected' : '' }}>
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
                                   id="cuota_reserva" name="cuota_reserva" value="{{ old('cuota_reserva', 0) }}" min="0" step="0.01">
                            @error('cuota_reserva')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="segundo_pago" class="form-label">Segundo Pago (50%)</label>
                            <input type="number" class="form-control @error('segundo_pago') is-invalid @enderror" 
                                   id="segundo_pago" name="segundo_pago" value="{{ old('segundo_pago', 0) }}" min="0" step="0.01">
                            @error('segundo_pago')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="saldo_final" class="form-label">Saldo Final</label>
                            <input type="number" class="form-control @error('saldo_final') is-invalid @enderror" 
                                   id="saldo_final" name="saldo_final" value="{{ old('saldo_final', 0) }}" min="0" step="0.01">
                            @error('saldo_final')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="fecha_pago_reserva" class="form-label">Fecha Pago Reserva</label>
                            <input type="date" class="form-control @error('fecha_pago_reserva') is-invalid @enderror" 
                                   id="fecha_pago_reserva" name="fecha_pago_reserva" value="{{ old('fecha_pago_reserva') }}">
                            @error('fecha_pago_reserva')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="fecha_segundo_pago" class="form-label">Fecha 2do Pago</label>
                            <input type="date" class="form-control @error('fecha_segundo_pago') is-invalid @enderror" 
                                   id="fecha_segundo_pago" name="fecha_segundo_pago" value="{{ old('fecha_segundo_pago') }}">
                            @error('fecha_segundo_pago')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="fecha_saldo" class="form-label">Fecha Saldo Final</label>
                            <input type="date" class="form-control @error('fecha_saldo') is-invalid @enderror" 
                                   id="fecha_saldo" name="fecha_saldo" value="{{ old('fecha_saldo') }}">
                            @error('fecha_saldo')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="estado_pago" class="form-label">Estado del Pago</label>
                        <select class="form-select @error('estado_pago') is-invalid @enderror" 
                                id="estado_pago" name="estado_pago">
                            <option value="Pendiente" {{ old('estado_pago', 'Pendiente') == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="Pagado" {{ old('estado_pago') == 'Pagado' ? 'selected' : '' }}>Pagado</option>
                            <option value="Atrasado" {{ old('estado_pago') == 'Atrasado' ? 'selected' : '' }}>Atrasado</option>
                        </select>
                        @error('estado_pago')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="notas" class="form-label">Notas</label>
                        <textarea class="form-control @error('notas') is-invalid @enderror" 
                                  id="notas" name="notas" rows="3">{{ old('notas') }}</textarea>
                        @error('notas')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Registrar Pago
                        </button>
                        <a href="{{ route('pagos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const viajeSelect = document.getElementById('viaje_id');
    const cuotaInput = document.getElementById('cuota_reserva');
    const segundoInput = document.getElementById('segundo_pago');
    const saldoInput = document.getElementById('saldo_final');

    function actualizarPagosPorViaje() {
        const selectedOption = viajeSelect.options[viajeSelect.selectedIndex];
        if (!selectedOption || !selectedOption.value) {
            return;
        }

        const cuota = selectedOption.dataset.cuota || '';
        const segundo = selectedOption.dataset.segundo || '';
        const saldo = selectedOption.dataset.saldo || '';

        if (cuotaInput.value === '' || cuotaInput.value === '0') {
            cuotaInput.value = cuota;
        }
        if (segundoInput.value === '' || segundoInput.value === '0') {
            segundoInput.value = segundo;
        }
        if (saldoInput.value === '' || saldoInput.value === '0') {
            saldoInput.value = saldo;
        }
    }

    viajeSelect.addEventListener('change', actualizarPagosPorViaje);
    document.addEventListener('DOMContentLoaded', function () {
        if (viajeSelect.value) {
            actualizarPagosPorViaje();
        }
    });
</script>
@endsection
