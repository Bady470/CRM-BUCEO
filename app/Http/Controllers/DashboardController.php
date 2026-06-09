<?php

namespace App\Http\Controllers;

use App\Models\Leads;
use App\Models\Viajes;
use App\Models\Pagos;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Estadísticas generales
        $totalLeads = Leads::count();
        $leadsInscritos = Leads::where('estado_crm', 'Inscrito')->count();
        $leadsCalientes = Leads::where('estado_crm', 'Caliente')->count();
        $leadsFrios = Leads::where('estado_crm', 'Frío')->count();
        
        // Viajes
        $viajes = Viajes::all();
        $viajesActivos = Viajes::where('estado', 'Activo')->count();
        
        // Pagos
        $totalRecaudado = Pagos::where('estado_pago', 'Pagado')->sum('total_pagado');
        $pagosPendientes = Pagos::where('estado_pago', 'Pendiente')->count();
        $pagosPendientesDetalle = Pagos::with('lead')
            ->where('estado_pago', 'Pendiente')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();
        
        // Gráficos de distribución
        $distribucionEstados = [
            'Inscrito' => Leads::where('estado_crm', 'Inscrito')->count(),
            'Caliente' => Leads::where('estado_crm', 'Caliente')->count(),
            'Tibio' => Leads::where('estado_crm', 'Tibio')->count(),
            'Frío' => Leads::where('estado_crm', 'Frío')->count(),
            'Descartado' => Leads::where('estado_crm', 'Descartado')->count(),
        ];
        
        return view('dashboard', compact(
            'totalLeads',
            'leadsInscritos',
            'leadsCalientes',
            'leadsFrios',
            'viajes',
            'viajesActivos',
            'totalRecaudado',
            'pagosPendientes',
            'pagosPendientesDetalle',
            'distribucionEstados'
        ));
    }
}
