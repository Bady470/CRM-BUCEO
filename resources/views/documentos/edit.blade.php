@extends('layouts.app')

@section('title', 'Editar Documento - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/documentos.css') }}">
@endpush

@section('content')
<div class="doc-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-file-edit me-2"></i> Editar Documento</h2>
        </div>
        <div>
            <a href="{{ route('documentos.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="doc-form-card">
            <div class="card-body">
                <form action="{{ route('documentos.update', $documento) }}" method="POST" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    @method('PUT')

                    <div class="col-md-6 input-group-icon">
                        <label for="lead_id" class="form-label">Cliente *</label>
                        <i class="fas fa-user"></i>
                        <select class="form-select @error('lead_id') is-invalid @enderror" id="lead_id" name="lead_id" required>
                            <option value="">Seleccionar cliente...</option>
                            @foreach ($leads as $lead)
                                <option value="{{ $lead->id }}" {{ old('lead_id', $documento->lead_id) == $lead->id ? 'selected' : '' }}>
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
                                <option value="{{ $viaje->id }}" {{ old('viaje_id', $documento->viaje_id) == $viaje->id ? 'selected' : '' }}>
                                    {{ $viaje->destino }} ({{ $viaje->fecha_inicio->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                        @error('viaje_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 input-group-icon">
                        <label for="tipo_documento" class="form-label">Tipo de Documento</label>
                        <i class="fas fa-file"></i>
                        <select class="form-select @error('tipo_documento') is-invalid @enderror" id="tipo_documento" name="tipo_documento">
                            <option value="">Seleccionar...</option>
                            <option value="Certificado Buceo" {{ old('tipo_documento', $documento->tipo_documento) == 'Certificado Buceo' ? 'selected' : '' }}>Certificado de Buceo</option>
                            <option value="Seguro DAN" {{ old('tipo_documento', $documento->tipo_documento) == 'Seguro DAN' ? 'selected' : '' }}>Seguro DAN</option>
                            <option value="Formulario Médico" {{ old('tipo_documento', $documento->tipo_documento) == 'Formulario Médico' ? 'selected' : '' }}>Formulario Médico</option>
                            <option value="Tiquete Aéreo" {{ old('tipo_documento', $documento->tipo_documento) == 'Tiquete Aéreo' ? 'selected' : '' }}>Tiquete Aéreo</option>
                        </select>
                        @error('tipo_documento')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6 input-group-icon">
                        <label for="estado_documento" class="form-label">Estado del Documento *</label>
                        <i class="fas fa-flag"></i>
                        <select class="form-select @error('estado_documento') is-invalid @enderror" id="estado_documento" name="estado_documento" required>
                            <option value="Falta" {{ old('estado_documento', $documento->estado_documento) == 'Falta' ? 'selected' : '' }}>Falta</option>
                            <option value="Pendiente" {{ old('estado_documento', $documento->estado_documento) == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="Entregado" {{ old('estado_documento', $documento->estado_documento) == 'Entregado' ? 'selected' : '' }}>Entregado</option>
                        </select>
                        @error('estado_documento')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 input-group-icon">
                        <label for="fecha_entrega" class="form-label">Fecha de Entrega</label>
                        <i class="fas fa-calendar"></i>
                        <input type="date" class="form-control @error('fecha_entrega') is-invalid @enderror"
                               id="fecha_entrega" name="fecha_entrega"
                               value="{{ old('fecha_entrega', $documento->fecha_entrega?->format('Y-m-d')) }}">
                        @error('fecha_entrega')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="archivo_path" class="form-label">Archivo</label>
                        <input type="file" class="form-control @error('archivo_path') is-invalid @enderror"
                               id="archivo_path" name="archivo_path" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        <div class="form-text">
                            @if ($documento->archivo_path)
                                Actual: <span style="color:#0ea5e9;">{{ $documento->archivo_path }}</span>
                            @else
                                Formatos: PDF, JPG, PNG, DOC.
                            @endif
                        </div>
                        @error('archivo_path')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="notas" class="form-label">Notas</label>
                        <textarea class="form-control @error('notas') is-invalid @enderror"
                                  id="notas" name="notas" rows="3" placeholder="Información adicional...">{{ old('notas', $documento->notas) }}</textarea>
                        @error('notas')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-12 d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Actualizar Documento
                        </button>
                        <a href="{{ route('documentos.show', $documento) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="doc-sidebar-card">
            <h6><i class="fas fa-lightbulb me-1" style="color:#00b4d8;"></i> Consejos</h6>
            <ul>
                <li>Modifica según el progreso del documento.</li>
                <li>Actualiza el estado a Entregado al recibirlo.</li>
                <li>Puedes reemplazar el archivo subiendo uno nuevo.</li>
                <li>Creado: {{ optional($documento->created_at)->format('d/m/Y H:i') }}.</li>
            </ul>
            <hr>
            <div>
                <label class="form-label" style="font-size:0.78rem; font-weight:600; color:#2c4a6a; text-transform:uppercase; letter-spacing:0.06em;">Recordatorio</label>
                <p style="font-size:0.82rem; color:#5a7d9a; margin:0;">
                    <i class="fas fa-info-circle me-1" style="color:#00b4d8;"></i>
                    Los campos marcados con * son obligatorios.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
