<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leads extends Model
{
    protected $fillable = [
        'nombre_completo',
        'telefono',
        'email',
        'ciudad',
        'nivel_buceo',
        'certificadora',
        'estado_crm',
        'equipo_propio',
        'num_inmersiones',
        'tiene_acompanante',
        'tipo_habitacion',
        'fecha_nacimiento',
        'notas',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'equipo_propio' => 'boolean',
        'tiene_acompanante' => 'boolean',
    ];

    // Relaciones
    public function pagos()
    {
        return $this->hasMany(Pagos::class, 'lead_id');
    }

    public function documentos()
    {
        return $this->hasMany(Documentos::class, 'lead_id');
    }

    public function viajes()
    {
        return $this->belongsToMany(Viajes::class, 'pagos', 'lead_id', 'viaje_id');
    }

    /**
     * Scope para filtrar por estado CRM
     */
    public function scopeByEstado($query, $estado)
    {
        return $query->where('estado_crm', $estado);
    }

    /**
     * Scope para filtrar leads calientes
     */
    public function scopeCalientes($query)
    {
        return $query->where('estado_crm', 'Caliente');
    }

    /**
     * Scope para filtrar leads inscritos
     */
    public function scopeInscritos($query)
    {
        return $query->where('estado_crm', 'Inscrito');
    }
}
