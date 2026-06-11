<?php

namespace App\Console\Commands;

use App\Models\Pagos;
use App\Models\User;
use App\Notifications\PagoAtrasado;
use Illuminate\Console\Command;

class CheckOverduePayments extends Command
{
    protected $signature = 'crm:check-overdue-payments';
    protected $description = 'Revisa pagos atrasados y envía notificaciones';

    public function handle(): void
    {
        $overdue = Pagos::where('estado_pago', 'Atrasado')
            ->orWhere(function ($q) {
                $q->where('estado_pago', 'Pendiente')
                  ->whereNull('fecha_pago_reserva')
                  ->whereNull('fecha_segundo_pago')
                  ->whereNull('fecha_saldo');
            })
            ->get();

        if ($overdue->isEmpty()) {
            $this->info('No se encontraron pagos atrasados.');
            return;
        }

        $users = User::all();
        foreach ($overdue as $pago) {
            foreach ($users as $user) {
                $user->notify(new PagoAtrasado($pago));
            }
        }

        $this->info("Notificaciones enviadas para {$overdue->count()} pago(s) atrasado(s).");
    }
}
