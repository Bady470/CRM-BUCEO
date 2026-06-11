<?php

namespace App\Notifications;

use App\Models\Documentos;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class DocumentoFaltante extends Notification implements ShouldQueue
{
    use Queueable;

    public Documentos $documento;

    public function __construct(Documentos $documento)
    {
        $this->documento = $documento;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Documento Faltante - CRM Buceo Providencia')
            ->greeting('¡Atención!')
            ->line("El documento {$this->documento->tipo_documento} de {$this->documento->lead->nombre_completo} para el viaje a {$this->documento->viaje->destino} está marcado como 'Falta'.")
            ->action('Ver Documento', url(route('documentos.show', $this->documento)))
            ->line('Gestiona la entrega del documento con el cliente.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'tipo' => 'documento_faltante',
            'documento_id' => $this->documento->id,
            'lead_nombre' => $this->documento->lead->nombre_completo,
            'viaje_destino' => $this->documento->viaje->destino,
            'tipo_documento' => $this->documento->tipo_documento,
            'url' => route('documentos.show', $this->documento),
        ];
    }
}
