<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documentos extends Model
{
    protected $fillable = [
        'lead_id',
        'viaje_id',
        'tipo_documento',
        'estado_documento',
        'archivo_path',
        'fecha_entrega',
        'notas',
    ];

    protected $casts = [
        'fecha_entrega' => 'date',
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
     * Scope para documentos entregados
     */
    public function scopeEntregados($query)
    {
        return $query->where('estado_documento', 'Entregado');
    }

    /**
     * Scope para documentos pendientes
     */
    public function scopePendientes($query)
    {
        return $query->where('estado_documento', 'Pendiente');
    }

    /**
     * Scope para documentos faltantes
     */
    public function scopeFaltantes($query)
    {
        return $query->where('estado_documento', 'Falta');
    }
}
