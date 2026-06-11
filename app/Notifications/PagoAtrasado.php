<?php

namespace App\Notifications;

use App\Models\Pagos;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class PagoAtrasado extends Notification implements ShouldQueue
{
    use Queueable;

    public Pagos $pago;

    public function __construct(Pagos $pago)
    {
        $this->pago = $pago;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pago Atrasado - CRM Buceo Providencia')
            ->greeting('¡Atención!')
            ->line("El pago de {$this->pago->lead->nombre_completo} para el viaje a {$this->pago->viaje->destino} está atrasado.")
            ->line("Monto pendiente: \$" . number_format($this->pago->saldo_pendiente, 2))
            ->action('Ver Pago', url(route('pagos.show', $this->pago)))
            ->line('Por favor contacta al cliente para regularizar.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'tipo' => 'pago_atrasado',
            'pago_id' => $this->pago->id,
            'lead_nombre' => $this->pago->lead->nombre_completo,
            'viaje_destino' => $this->pago->viaje->destino,
            'monto_pendiente' => $this->pago->saldo_pendiente,
            'url' => route('pagos.show', $this->pago),
        ];
    }
}
