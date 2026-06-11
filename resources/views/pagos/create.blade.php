@extends('layouts.app')

@section('title', 'Registrar Pago - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pagos.css') }}">
@endpush

@section('content')
<div class="pagos-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-money-bill-wave me-2"></i> Registrar Nuevo Pago</h2>
        </div>
        <div>
            <a href="{{ route('pagos.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="pagos-form-card">
            <div class="card-body">
                <form action="{{ route('pagos.store') }}" method="POST" class="row g-3">
                    @csrf

                    <div class="col-md-6 input-group-icon">
                        <label for="lead_id" class="form-label">Cliente *</label>
                        <i class="fas fa-user"></i>
                        <select class="form-select @error('lead_id') is-invalid @enderror" id="lead_id" name="lead_id" required>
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
                    <div class="col-md-6 input-group-icon">
                        <label for="viaje_id" class="form-label">Viaje *</label>
                        <i class="fas fa-plane"></i>
                        <select class="form-select @error('viaje_id') is-invalid @enderror" id="viaje_id" name="viaje_id" required>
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

                    <div class="col-md-4 input-group-icon">
                        <label for="cuota_reserva" class="form-label">Cuota de Reserva</label>
                        <i class="fas fa-hand-holding-dollar"></i>
                        <input type="number" class="form-control @error('cuota_reserva') is-invalid @enderror"
                               id="cuota_reserva" name="cuota_reserva" value="{{ old('cuota_reserva', 0) }}" min="0" step="0.01">
                        @error('cuota_reserva')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-4 input-group-icon">
                        <label for="segundo_pago" class="form-label">Segundo Pago (50%)</label>
                        <i class="fas fa-credit-card"></i>
                        <input type="number" class="form-control @error('segundo_pago') is-invalid @enderror"
                               id="segundo_pago" name="segundo_pago" value="{{ old('segundo_pago', 0) }}" min="0" step="0.01">
                        @error('segundo_pago')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-4 input-group-icon">
                        <label for="saldo_final" class="form-label">Saldo Final</label>
                        <i class="fas fa-money-bill"></i>
                        <input type="number" class="form-control @error('saldo_final') is-invalid @enderror"
                               id="saldo_final" name="saldo_final" value="{{ old('saldo_final', 0) }}" min="0" step="0.01">
                        @error('saldo_final')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-4 input-group-icon">
                        <label for="fecha_pago_reserva" class="form-label">Fecha Pago Reserva</label>
                        <i class="fas fa-calendar"></i>
                        <input type="date" class="form-control @error('fecha_pago_reserva') is-invalid @enderror"
                               id="fecha_pago_reserva" name="fecha_pago_reserva" value="{{ old('fecha_pago_reserva') }}">
                        @error('fecha_pago_reserva')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-4 input-group-icon">
                        <label for="fecha_segundo_pago" class="form-label">Fecha 2do Pago</label>
                        <i class="fas fa-calendar"></i>
                        <input type="date" class="form-control @error('fecha_segundo_pago') is-invalid @enderror"
                               id="fecha_segundo_pago" name="fecha_segundo_pago" value="{{ old('fecha_segundo_pago') }}">
                        @error('fecha_segundo_pago')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-4 input-group-icon">
                        <label for="fecha_saldo" class="form-label">Fecha Saldo Final</label>
                        <i class="fas fa-calendar"></i>
                        <input type="date" class="form-control @error('fecha_saldo') is-invalid @enderror"
                               id="fecha_saldo" name="fecha_saldo" value="{{ old('fecha_saldo') }}">
                        @error('fecha_saldo')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 input-group-icon">
                        <label for="estado_pago" class="form-label">Estado del Pago</label>
                        <i class="fas fa-flag"></i>
                        <select class="form-select @error('estado_pago') is-invalid @enderror" id="estado_pago" name="estado_pago">
                            <option value="Pendiente" {{ old('estado_pago', 'Pendiente') == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="Pagado" {{ old('estado_pago') == 'Pagado' ? 'selected' : '' }}>Pagado</option>
                            <option value="Atrasado" {{ old('estado_pago') == 'Atrasado' ? 'selected' : '' }}>Atrasado</option>
                        </select>
                        @error('estado_pago')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="notas" class="form-label">Notas</label>
                        <textarea class="form-control @error('notas') is-invalid @enderror"
                                  id="notas" name="notas" rows="3" placeholder="Información adicional...">{{ old('notas') }}</textarea>
                        @error('notas')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-12 d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Registrar Pago
                        </button>
                        <a href="{{ route('pagos.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="pagos-sidebar-card">
            <h6><i class="fas fa-lightbulb me-1" style="color:#00b4d8;"></i> Consejos</h6>
            <ul>
                <li>Selecciona el cliente y viaje para auto-llenar montos.</li>
                <li>Registra las fechas de cada pago para tracking.</li>
                <li>El estado se actualiza según los montos registrados.</li>
            </ul>
            <hr>
            <div>
                <label class="form-label" style="font-size:0.78rem; font-weight:600; color:#2c4a6a; text-transform:uppercase; letter-spacing:0.06em;">Auto-cálculo</label>
                <p style="font-size:0.82rem; color:#5a7d9a; margin:0;">
                    <i class="fas fa-magic me-1" style="color:#00b4d8;"></i>
                    Los montos se cargan automáticamente al seleccionar un viaje.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const viajeSelect = document.getElementById('viaje_id');
    const cuotaInput = document.getElementById('cuota_reserva');
    const segundoInput = document.getElementById('segundo_pago');
    const saldoInput = document.getElementById('saldo_final');

    function actualizarPagosPorViaje() {
        const selectedOption = viajeSelect.options[viajeSelect.selectedIndex];
        if (!selectedOption || !selectedOption.value) return;

        const cuota = selectedOption.dataset.cuota || '';
        const segundo = selectedOption.dataset.segundo || '';
        const saldo = selectedOption.dataset.saldo || '';

        if (cuotaInput.value === '' || cuotaInput.value === '0') cuotaInput.value = cuota;
        if (segundoInput.value === '' || segundoInput.value === '0') segundoInput.value = segundo;
        if (saldoInput.value === '' || saldoInput.value === '0') saldoInput.value = saldo;
    }

    viajeSelect.addEventListener('change', actualizarPagosPorViaje);
    if (viajeSelect.value) actualizarPagosPorViaje();
});
</script>
@endsection
