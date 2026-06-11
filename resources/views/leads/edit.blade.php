@extends('layouts.app')

@section('title', 'Editar Lead - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/leads.css') }}">
@endpush

@section('content')
<div class="leads-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-edit me-2"></i> Editar Lead: {{ $lead->nombre_completo }}</h2>
        </div>
        <div>
            <a href="{{ route('leads.show', $lead) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="leads-form-card">
            <div class="card-body">
                <form action="{{ route('leads.update', $lead) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-12 mb-3 input-group-icon">
                            <label for="nombre_completo" class="form-label">Nombre Completo *</label>
                            <i class="fas fa-user"></i>
                            <input type="text" class="form-control @error('nombre_completo') is-invalid @enderror"
                                   id="nombre_completo" name="nombre_completo" value="{{ old('nombre_completo', $lead->nombre_completo) }}" required>
                            @error('nombre_completo')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3 input-group-icon">
                            <label for="email" class="form-label">Email</label>
                            <i class="fas fa-envelope"></i>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email', $lead->email) }}" placeholder="correo@ejemplo.com">
                            @error('email')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3 input-group-icon">
                            <label for="telefono" class="form-label">Teléfono/WhatsApp</label>
                            <i class="fas fa-phone"></i>
                            <input type="text" class="form-control @error('telefono') is-invalid @enderror"
                                   id="telefono" name="telefono" value="{{ old('telefono', $lead->telefono) }}" placeholder="+57 300 000 0000">
                            @error('telefono')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3 input-group-icon">
                            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                            <i class="fas fa-cake-candles"></i>
                            <input type="date" class="form-control @error('fecha_nacimiento') is-invalid @enderror"
                                   id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $lead->fecha_nacimiento) }}">
                            @error('fecha_nacimiento')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3 input-group-icon">
                            <label for="ciudad" class="form-label">Ciudad</label>
                            <i class="fas fa-city"></i>
                            <input type="text" class="form-control @error('ciudad') is-invalid @enderror"
                                   id="ciudad" name="ciudad" value="{{ old('ciudad', $lead->ciudad) }}" placeholder="Ciudad de residencia">
                            @error('ciudad')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3 input-group-icon">
                            <label for="nivel_buceo" class="form-label">Nivel de Buceo</label>
                            <i class="fas fa-water"></i>
                            <select class="form-select @error('nivel_buceo') is-invalid @enderror"
                                    id="nivel_buceo" name="nivel_buceo">
                                <option value="">Seleccionar...</option>
                                <option value="OW" {{ old('nivel_buceo', $lead->nivel_buceo) == 'OW' ? 'selected' : '' }}>Open Water (OW)</option>
                                <option value="AOW" {{ old('nivel_buceo', $lead->nivel_buceo) == 'AOW' ? 'selected' : '' }}>Advanced Open Water (AOW)</option>
                                <option value="Rescue" {{ old('nivel_buceo', $lead->nivel_buceo) == 'Rescue' ? 'selected' : '' }}>Rescue Diver</option>
                                <option value="Divemaster" {{ old('nivel_buceo', $lead->nivel_buceo) == 'Divemaster' ? 'selected' : '' }}>Divemaster</option>
                                <option value="Nitrox" {{ old('nivel_buceo', $lead->nivel_buceo) == 'Nitrox' ? 'selected' : '' }}>Nitrox</option>
                                <option value="Otro" {{ old('nivel_buceo', $lead->nivel_buceo) == 'Otro' ? 'selected' : '' }}>Otro</option>
                            </select>
                            @error('nivel_buceo')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3 input-group-icon">
                            <label for="certificadora" class="form-label">Certificadora</label>
                            <i class="fas fa-certificate"></i>
                            <select class="form-select @error('certificadora') is-invalid @enderror"
                                    id="certificadora" name="certificadora">
                                <option value="">Seleccionar...</option>
                                <option value="PADI" {{ old('certificadora', $lead->certificadora) == 'PADI' ? 'selected' : '' }}>PADI</option>
                                <option value="SSI" {{ old('certificadora', $lead->certificadora) == 'SSI' ? 'selected' : '' }}>SSI</option>
                                <option value="NAUI" {{ old('certificadora', $lead->certificadora) == 'NAUI' ? 'selected' : '' }}>NAUI</option>
                                <option value="TDI" {{ old('certificadora', $lead->certificadora) == 'TDI' ? 'selected' : '' }}>TDI</option>
                                <option value="Otro" {{ old('certificadora', $lead->certificadora) == 'Otro' ? 'selected' : '' }}>Otro</option>
                            </select>
                            @error('certificadora')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3 input-group-icon">
                            <label for="num_inmersiones" class="form-label">Número de Inmersiones</label>
                            <i class="fas fa-dice-d6"></i>
                            <input type="number" class="form-control @error('num_inmersiones') is-invalid @enderror"
                                   id="num_inmersiones" name="num_inmersiones" value="{{ old('num_inmersiones', $lead->num_inmersiones) }}" min="0">
                            @error('num_inmersiones')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3 input-group-icon">
                            <label for="tipo_habitacion" class="form-label">Tipo de Habitación</label>
                            <i class="fas fa-bed"></i>
                            <select class="form-select @error('tipo_habitacion') is-invalid @enderror"
                                    id="tipo_habitacion" name="tipo_habitacion">
                                <option value="">Seleccionar...</option>
                                <option value="Sencilla" {{ old('tipo_habitacion', $lead->tipo_habitacion) == 'Sencilla' ? 'selected' : '' }}>Sencilla</option>
                                <option value="Doble" {{ old('tipo_habitacion', $lead->tipo_habitacion) == 'Doble' ? 'selected' : '' }}>Doble</option>
                                <option value="Triple" {{ old('tipo_habitacion', $lead->tipo_habitacion) == 'Triple' ? 'selected' : '' }}>Triple</option>
                            </select>
                            @error('tipo_habitacion')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="equipo_propio" name="equipo_propio"
                                       value="1" {{ old('equipo_propio', $lead->equipo_propio) ? 'checked' : '' }}>
                                <label class="form-check-label" for="equipo_propio">
                                    <i class="fas fa-check me-1" style="color:#00b4d8;font-size:0.7rem;"></i> Tiene equipo propio
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="tiene_acompanante" name="tiene_acompanante"
                                       value="1" {{ old('tiene_acompanante', $lead->tiene_acompanante) ? 'checked' : '' }}>
                                <label class="form-check-label" for="tiene_acompanante">
                                    <i class="fas fa-user-friends me-1" style="color:#00b4d8;font-size:0.7rem;"></i> Tiene acompañante
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3 input-group-icon">
                            <label for="estado_crm" class="form-label">Estado CRM</label>
                            <i class="fas fa-tag"></i>
                            <select class="form-select @error('estado_crm') is-invalid @enderror"
                                    id="estado_crm" name="estado_crm">
                                <option value="Inscrito" {{ old('estado_crm', $lead->estado_crm) == 'Inscrito' ? 'selected' : '' }}>Inscrito</option>
                                <option value="Caliente" {{ old('estado_crm', $lead->estado_crm) == 'Caliente' ? 'selected' : '' }}>Caliente</option>
                                <option value="Tibio" {{ old('estado_crm', $lead->estado_crm) == 'Tibio' ? 'selected' : '' }}>Tibio</option>
                                <option value="Frío" {{ old('estado_crm', $lead->estado_crm) == 'Frío' ? 'selected' : '' }}>Frío</option>
                                <option value="Descartado" {{ old('estado_crm', $lead->estado_crm) == 'Descartado' ? 'selected' : '' }}>Descartado</option>
                            </select>
                            @error('estado_crm')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notas" class="form-label">Notas</label>
                        <textarea class="form-control @error('notas') is-invalid @enderror"
                                  id="notas" name="notas" rows="4" placeholder="Información adicional relevante...">{{ old('notas', $lead->notas) }}</textarea>
                        @error('notas')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Guardar Cambios
                        </button>
                        <a href="{{ route('leads.show', $lead) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="leads-sidebar-card">
            <h6><i class="fas fa-lightbulb me-1" style="color:#00b4d8;"></i> Editando Lead</h6>
            <ul>
                <li>Actualiza la información del cliente cuando sea necesario.</li>
                <li>Cambia el estado CRM según el progreso del lead.</li>
                <li>Revisa que los datos de contacto estén correctos.</li>
            </ul>
            <hr>
            <div>
                <label class="form-label" style="font-size:0.78rem; font-weight:600; color:#2c4a6a; text-transform:uppercase; letter-spacing:0.06em;">Creación</label>
                <p style="font-size:0.82rem; color:#5a7d9a; margin:0;">
                    <i class="fas fa-calendar me-1" style="color:#00b4d8;"></i>
                    Creado el {{ $lead->created_at->format('d/m/Y') }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
