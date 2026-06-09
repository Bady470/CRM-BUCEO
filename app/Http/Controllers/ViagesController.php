<?php

namespace App\Http\Controllers;

use App\Models\Viajes;
use Illuminate\Http\Request;

class ViagesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $viajes = Viajes::paginate(15);
        return view('viajes.index', compact('viajes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('viajes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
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

    /**
     * Display the specified resource.
     */
    public function show(Viajes $viaje)
    {
        $viaje->load('pagos.lead', 'documentos');
        return view('viajes.show', compact('viaje'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Viajes $viaje)
    {
        return view('viajes.edit', compact('viaje'));
    }

    /**
     * Update the specified resource in storage.
     */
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Viajes $viaje)
    {
        $viaje->delete();
        return redirect()->route('viajes.index')->with('success', 'Viaje eliminado exitosamente.');
    }
}
