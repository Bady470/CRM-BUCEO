<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Viajes extends Model
{
    protected $fillable = [
        'destino',
        'fecha_inicio',
        'fecha_fin',
        'cupos_totales',
        'cupos_disponibles',
        'costo_por_persona',
        'costo_reserva',
        'segundo_pago',
        'saldo_final',
        'descripcion',
        'estado',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'costo_por_persona' => 'decimal:2',
        'costo_reserva' => 'decimal:2',
        'segundo_pago' => 'decimal:2',
        'saldo_final' => 'decimal:2',
    ];

    // Relaciones
    public function pagos()
    {
        return $this->hasMany(Pagos::class, 'viaje_id');
    }

    public function documentos()
    {
        return $this->hasMany(Documentos::class, 'viaje_id');
    }

    public function leads()
    {
        return $this->belongsToMany(Leads::class, 'pagos', 'viaje_id', 'lead_id');
    }

    /**
     * Scope para viajes activos
     */
    public function scopeActivos($query)
    {
        return $query->where('estado', 'Activo');
    }

    /**
     * Scope para viajes próximos
     */
    public function scopeProximos($query)
    {
        return $query->where('fecha_inicio', '>=', now())->orderBy('fecha_inicio');
    }

    /**
     * Obtener el total recaudado en este viaje
     */
    public function getTotalRecaudadoAttribute()
    {
        return $this->pagos->sum('total_pagado');
    }
}
