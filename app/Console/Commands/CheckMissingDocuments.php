<?php

namespace App\Console\Commands;

use App\Models\Documentos;
use App\Models\User;
use App\Notifications\DocumentoFaltante;
use Illuminate\Console\Command;

class CheckMissingDocuments extends Command
{
    protected $signature = 'crm:check-missing-documents';
    protected $description = 'Revisa documentos faltantes y envía notificaciones';

    public function handle(): void
    {
        $missing = Documentos::where('estado_documento', 'Falta')->get();

        if ($missing->isEmpty()) {
            $this->info('No se encontraron documentos faltantes.');
            return;
        }

        $users = User::all();
        foreach ($missing as $doc) {
            foreach ($users as $user) {
                $user->notify(new DocumentoFaltante($doc));
            }
        }

        $this->info("Notificaciones enviadas para {$missing->count()} documento(s) faltante(s).");
    }
}
