<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pagos extends Model
{
    protected $fillable = [
        'lead_id',
        'viaje_id',
        'cuota_reserva',
        'segundo_pago',
        'saldo_final',
        'total_pagado',
        'fecha_pago_reserva',
        'fecha_segundo_pago',
        'fecha_saldo',
        'estado_pago',
        'notas',
    ];

    protected $casts = [
        'cuota_reserva' => 'decimal:2',
        'segundo_pago' => 'decimal:2',
        'saldo_final' => 'decimal:2',
        'total_pagado' => 'decimal:2',
        'fecha_pago_reserva' => 'date',
        'fecha_segundo_pago' => 'date',
        'fecha_saldo' => 'date',
    ];

    // Relaciones
    public function lead()
    {
        return $this->belongsTo(Leads::class, 'lead_id');
    }

    public function viaje()
    {
        return $this->belongsTo(Viajes::class, 'viaje_id');
    }

    /**
     * Scope para pagos pendientes
     */
    public function scopePendientes($query)
    {
        return $query->where('estado_pago', 'Pendiente');
    }

    /**
     * Scope para pagos atrasados
     */
    public function scopeAtrasados($query)
    {
        return $query->where('estado_pago', 'Atrasado');
    }

    /**
     * Scope para pagos completados
     */
    public function scopePagados($query)
    {
        return $query->where('estado_pago', 'Pagado');
    }

    /**
     * Calcular el saldo pendiente
     */
    public function getSaldoPendienteAttribute()
    {
        $totalDeuda = $this->cuota_reserva + $this->segundo_pago + $this->saldo_final;
        return max(0, $totalDeuda - $this->total_pagado);
    }

    /**
     * Obtener el total completo del pasaje
     */
    public function getTotalPasajeAttribute()
    {
        return $this->cuota_reserva + $this->segundo_pago + $this->saldo_final;
    }
}
