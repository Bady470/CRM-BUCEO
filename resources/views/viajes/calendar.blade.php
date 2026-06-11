@extends('layouts.app')

@section('title', 'Calendario de Viajes - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/calendar.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.css">
@endpush

@section('content')
<div class="cal-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-calendar-alt me-2"></i> Calendario de Viajes</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('viajes.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-table me-1"></i> Vista Tabla
            </a>
            <a href="{{ route('viajes.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Nuevo Viaje
            </a>
        </div>
    </div>
</div>

<div id="calendar"></div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'es',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,dayGridWeek,listMonth'
                },
                buttonText: {
                    today: 'Hoy',
                    month: 'Mes',
                    week: 'Semana',
                    list: 'Lista'
                },
                height: 'auto',
                firstDay: 1,
                eventColor: '#00b4d8',
                eventDisplay: 'block',
                eventSources: [
                    {
                        url: '{{ route("viajes.calendar.data") }}',
                        method: 'GET',
                        failure: function() { console.error('Error cargando viajes'); }
                    }
                ],
                eventDidMount: function(info) {
                    const props = info.event.extendedProps;
                    if (props.ocupacion) {
                        const el = info.el;
                        const tooltip = document.createElement('div');
                        tooltip.style.cssText = 'font-size:0.7rem;opacity:0.85;padding:0 4px 2px;';
                        tooltip.textContent = props.ocupacion + ' ocupado';
                        el.querySelector('.fc-event-title-container')?.appendChild(tooltip);
                    }
                }
            });
            calendar.render();
        });
    </script>
@endpush
