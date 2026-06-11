<?php

namespace App\Notifications;

use App\Models\Leads;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class LeadEstadoCambiado extends Notification implements ShouldQueue
{
    use Queueable;

    public Leads $lead;
    public string $estadoAnterior;
    public string $estadoNuevo;

    public function __construct(Leads $lead, string $estadoAnterior, string $estadoNuevo)
    {
        $this->lead = $lead;
        $this->estadoAnterior = $estadoAnterior;
        $this->estadoNuevo = $estadoNuevo;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Lead Cambió de Estado - CRM Buceo Providencia')
            ->greeting('Actualización de Lead')
            ->line("{$this->lead->nombre_completo} cambió de '{$this->estadoAnterior}' a '{$this->estadoNuevo}'.")
            ->action('Ver Lead', url(route('leads.show', $this->lead)));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'tipo' => 'lead_estado_cambiado',
            'lead_id' => $this->lead->id,
            'lead_nombre' => $this->lead->nombre_completo,
            'estado_anterior' => $this->estadoAnterior,
            'estado_nuevo' => $this->estadoNuevo,
            'url' => route('leads.show', $this->lead),
        ];
    }
}
