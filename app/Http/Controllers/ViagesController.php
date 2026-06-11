<?php

namespace App\Http\Controllers;

use App\Models\Viajes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ViagesController extends Controller
{
    public function index()
    {
        $viajes = Viajes::paginate(15);
        return view('viajes.index', compact('viajes'));
    }

    public function calendar()
    {
        return view('viajes.calendar');
    }

    public function calendarData()
    {
        $viajes = Viajes::with('pagos')->get();

        $events = $viajes->map(function ($viaje) {
            $ocupacion = $viaje->cupos_totales - $viaje->cupos_disponibles;
            $pct = $viaje->cupos_totales > 0 ? round(($ocupacion / $viaje->cupos_totales) * 100) : 0;

            $colors = [
                'Planificado' => '#3b82f6',
                'Activo' => '#10b981',
                'Completado' => '#6b7280',
                'Cancelado' => '#ef4444',
            ];

            return [
                'title' => $viaje->destino . " ({$ocupacion}/{$viaje->cupos_totales})",
                'start' => $viaje->fecha_inicio->format('Y-m-d'),
                'end' => $viaje->fecha_fin->copy()->addDay()->format('Y-m-d'),
                'color' => $colors[$viaje->estado] ?? '#3b82f6',
                'url' => route('viajes.show', $viaje),
                'extendedProps' => [
                    'destino' => $viaje->destino,
                    'estado' => $viaje->estado,
                    'ocupacion' => $pct . '%',
                    'recaudado' => '$' . number_format($viaje->total_recaudado, 2),
                ],
            ];
        });

        return response()->json($events);
    }

    public function create()
    {
        return view('viajes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'destino' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'cupos_totales' => 'required|integer|min:1',
            'costo_por_persona' => 'required|numeric|min:0',
            'costo_reserva' => 'required|numeric|min:0',
            'segundo_pago' => 'required|numeric|min:0',
            'saldo_final' => 'required|numeric|min:0',
            'descripcion' => 'nullable|string',
            'estado' => 'in:Planificado,Activo,Completado,Cancelado',
        ]);

        $validated['cupos_disponibles'] = $validated['cupos_totales'];
        Viajes::create($validated);

        return redirect()->route('viajes.index')->with('success', 'Viaje creado exitosamente.');
    }

    public function show(Viajes $viaje)
    {
        $viaje->load('pagos.lead', 'documentos');
        return view('viajes.show', compact('viaje'));
    }

    public function edit(Viajes $viaje)
    {
        return view('viajes.edit', compact('viaje'));
    }

    public function update(Request $request, Viajes $viaje)
    {
        $validated = $request->validate([
            'destino' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'cupos_totales' => 'required|integer|min:1',
            'costo_por_persona' => 'required|numeric|min:0',
            'costo_reserva' => 'required|numeric|min:0',
            'segundo_pago' => 'required|numeric|min:0',
            'saldo_final' => 'required|numeric|min:0',
            'descripcion' => 'nullable|string',
            'estado' => 'in:Planificado,Activo,Completado,Cancelado',
        ]);

        $viaje->update($validated);

        return redirect()->route('viajes.show', $viaje)->with('success', 'Viaje actualizado exitosamente.');
    }

    public function destroy(Viajes $viaje)
    {
        $viaje->delete();
        return redirect()->route('viajes.index')->with('success', 'Viaje eliminado exitosamente.');
    }
}
