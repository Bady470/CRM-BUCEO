@extends('layouts.app')

@section('title', 'Editar Documento - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/documentos.css') }}">
@endpush

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="fas fa-edit"></i> Editar Documento</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('documentos.update', $documento) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="lead_id" class="form-label">Cliente *</label>
                            <select class="form-select @error('lead_id') is-invalid @enderror" 
                                    id="lead_id" name="lead_id" required>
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
                        <div class="col-md-6 mb-3">
                            <label for="viaje_id" class="form-label">Viaje *</label>
                            <select class="form-select @error('viaje_id') is-invalid @enderror" 
                                    id="viaje_id" name="viaje_id" required>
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
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tipo_documento" class="form-label">Tipo de Documento</label>
                            <select class="form-select @error('tipo_documento') is-invalid @enderror" 
                                    id="tipo_documento" name="tipo_documento">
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
                        <div class="col-md-6 mb-3">
                            <label for="estado_documento" class="form-label">Estado del Documento *</label>
                            <select class="form-select @error('estado_documento') is-invalid @enderror" 
                                    id="estado_documento" name="estado_documento" required>
                                <option value="Falta" {{ old('estado_documento', $documento->estado_documento) == 'Falta' ? 'selected' : '' }}>Falta</option>
                                <option value="Pendiente" {{ old('estado_documento', $documento->estado_documento) == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="Entregado" {{ old('estado_documento', $documento->estado_documento) == 'Entregado' ? 'selected' : '' }}>Entregado</option>
                            </select>
                            @error('estado_documento')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fecha_entrega" class="form-label">Fecha de Entrega</label>
                            <input type="date" class="form-control @error('fecha_entrega') is-invalid @enderror" 
                                   id="fecha_entrega" name="fecha_entrega" value="{{ old('fecha_entrega', $documento->fecha_entrega) }}">
                            @error('fecha_entrega')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="archivo_path" class="form-label">Ruta del Archivo</label>
                            <input type="text" class="form-control @error('archivo_path') is-invalid @enderror" 
                                   id="archivo_path" name="archivo_path" value="{{ old('archivo_path', $documento->archivo_path) }}" placeholder="Ej: /documentos/certificado_001.pdf">
                            @error('archivo_path')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notas" class="form-label">Notas</label>
                        <textarea class="form-control @error('notas') is-invalid @enderror" 
                                  id="notas" name="notas" rows="3">{{ old('notas', $documento->notas) }}</textarea>
                        @error('notas')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar Cambios
                        </button>
                        <a href="{{ route('documentos.show', $documento) }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
