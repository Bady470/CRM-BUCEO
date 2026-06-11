@extends('layouts.app')

@section('title', 'Kanban Leads - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/kanban.css') }}">
@endpush

@section('content')
<div class="kanban-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-columns me-2"></i> Pipeline de Leads</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('leads.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-table me-1"></i> Vista Tabla
            </a>
            <a href="{{ route('leads.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Nuevo Lead
            </a>
        </div>
    </div>
</div>

<div class="kanban-board" id="kanbanBoard">
    @foreach ($estados as $estado)
        @php
            $badgeClass = match($estado) {
                'Inscrito' => 'bg-success',
                'Caliente' => 'bg-warning text-dark',
                'Tibio' => 'bg-info text-dark',
                'Frío' => 'bg-primary',
                'Descartado' => 'bg-secondary',
                default => 'bg-secondary'
            };
            $icon = match($estado) {
                'Inscrito' => 'fa-check-circle',
                'Caliente' => 'fa-fire',
                'Tibio' => 'fa-temperature-half',
                'Frío' => 'fa-snowflake',
                'Descartado' => 'fa-ban',
                default => 'fa-circle'
            };
        @endphp
        <div class="kanban-column" data-estado="{{ $estado }}">
            <div class="kanban-column-header {{ $badgeClass }}">
                <span><i class="fas {{ $icon }} me-1"></i> {{ $estado }}</span>
                <span class="count">{{ $columnas[$estado]->count() }}</span>
            </div>
            <div class="kanban-column-body" data-estado="{{ $estado }}">
                @foreach ($columnas[$estado] as $lead)
                    <div class="kanban-card" data-id="{{ $lead->id }}" draggable="true">
                        <div class="card-title">{{ $lead->nombre_completo }}</div>
                        <div class="card-sub">
                            @if ($lead->nivel_buceo)
                                <span><i class="fas fa-certificate"></i> {{ $lead->nivel_buceo }}</span>
                            @endif
                            @if ($lead->num_inmersiones)
                                <span><i class="fas fa-water"></i> {{ $lead->num_inmersiones }}</span>
                            @endif
                        </div>
                        <div class="card-sub mt-1">
                            <a href="{{ route('leads.show', $lead) }}" class="text-decoration-none" style="font-size:0.72rem;color:var(--ocean-accent);">
                                <i class="fas fa-eye"></i> Ver perfil
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        document.querySelectorAll('.kanban-column-body').forEach(function(el) {
            new Sortable(el, {
                group: 'leads',
                animation: 200,
                ghostClass: 'dragging',
                onEnd: function(evt) {
                    const card = evt.item;
                    const leadId = card.dataset.id;
                    const newEstado = evt.to.dataset.estado;

                    // Update counts
                    document.querySelectorAll('.kanban-column-body').forEach(function(body) {
                        const header = body.closest('.kanban-column').querySelector('.count');
                        header.textContent = body.children.length;
                    });

                    fetch('{{ route("leads.kanban.update") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({ lead_id: leadId, estado_crm: newEstado }),
                    }).then(function(r) { return r.json(); }).then(function(data) {
                        if (!data.success) {
                            location.reload();
                        }
                    }).catch(function() { location.reload(); });
                }
            });
        });
    </script>
@endpush
@endsection
