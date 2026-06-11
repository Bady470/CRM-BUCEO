@extends('layouts.app')

@section('title', 'Notificaciones - CRM Buceo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/notifications.css') }}">
@endpush

@section('content')
<div class="notif-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-bell me-2"></i> Notificaciones</h2>
        </div>
        <div>
            @if (Auth::user()->unreadNotifications->count() > 0)
                <button class="btn btn-outline-secondary btn-sm" id="markAllRead">
                    <i class="fas fa-check-double me-1"></i> Marcar todas como leídas
                </button>
            @endif
        </div>
    </div>
</div>

<div class="notif-card">
    <div class="card-body">
        @php
            $notifications = Auth::user()->notifications()->orderByDesc('created_at')->paginate(20);
        @endphp

        @if ($notifications->count() > 0)
            <ul class="notif-list">
                @foreach ($notifications as $notification)
                    @php
                        $data = $notification->data;
                        $iconClass = match($data['tipo'] ?? '') {
                            'pago_atrasado' => 'pago',
                            'documento_faltante' => 'doc',
                            'lead_estado_cambiado' => 'lead',
                            default => 'lead'
                        };
                        $icon = match($data['tipo'] ?? '') {
                            'pago_atrasado' => 'fa-hourglass-end',
                            'documento_faltante' => 'fa-file-excel',
                            'lead_estado_cambiado' => 'fa-exchange-alt',
                            default => 'fa-circle'
                        };
                        $title = match($data['tipo'] ?? '') {
                            'pago_atrasado' => 'Pago Atrasado',
                            'documento_faltante' => 'Documento Faltante',
                            'lead_estado_cambiado' => 'Lead Cambió de Estado',
                            default => 'Notificación'
                        };
                        $text = match($data['tipo'] ?? '') {
                            'pago_atrasado' => $data['lead_nombre'] . ' - ' . $data['viaje_destino'] . ' ($' . number_format($data['monto_pendiente'], 2) . ')',
                            'documento_faltante' => $data['lead_nombre'] . ' - ' . $data['tipo_documento'] . ' (' . $data['viaje_destino'] . ')',
                            'lead_estado_cambiado' => $data['lead_nombre'] . ': ' . $data['estado_anterior'] . ' → ' . $data['estado_nuevo'],
                            default => 'Notificación'
                        };
                    @endphp
                    <li class="notif-item {{ $notification->read_at ? '' : 'unread' }}" data-id="{{ $notification->id }}">
                        <div class="notif-icon {{ $iconClass }}">
                            <i class="fas {{ $icon }}"></i>
                        </div>
                        <div class="notif-body">
                            <div class="notif-title">{{ $title }}</div>
                            <div class="notif-text">{{ $text }}</div>
                            <div class="notif-time">{{ $notification->created_at->diffForHumans() }}</div>
                        </div>
                        <div class="notif-action">
                            @if (isset($data['url']))
                                <a href="{{ $data['url'] }}" class="btn-ocean-sm" title="Ver">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="d-flex justify-content-center p-3 border-top" style="border-color:rgba(0,180,216,0.06);">
                {{ $notifications->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-bell" style="font-size:2.5rem; color:rgba(0,180,216,0.25); margin-bottom:1rem; display:block;"></i>
                <p style="color:#5a7d9a;">No hay notificaciones.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('markAllRead')?.addEventListener('click', function() {
        fetch('{{ route("notifications.readAll") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        }).then(function() { location.reload(); });
    });
</script>
@endpush
