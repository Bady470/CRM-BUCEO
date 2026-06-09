<?php

namespace App\Http\Controllers;

use App\Models\Leads;
use Illuminate\Http\Request;

class LeadsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $leads = Leads::paginate(15);
        return view('leads.index', compact('leads'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('leads.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'ciudad' => 'nullable|string|max:255',
            'nivel_buceo' => 'nullable|in:OW,AOW,Rescue,Divemaster,Nitrox,Otro',
            'certificadora' => 'nullable|in:PADI,SSI,NAUI,TDI,Otro',
            'estado_crm' => 'in:Inscrito,Caliente,Tibio,Frío,Descartado',
            'equipo_propio' => 'boolean',
            'num_inmersiones' => 'integer|min:0',
            'tiene_acompanante' => 'boolean',
            'tipo_habitacion' => 'nullable|in:Sencilla,Doble,Triple',
            'fecha_nacimiento' => 'nullable|date',
            'notas' => 'nullable|string',
        ]);

        Leads::create($validated);

        return redirect()->route('leads.index')->with('success', 'Lead creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Leads $lead)
    {
        return view('leads.show', compact('lead'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Leads $lead)
    {
        return view('leads.edit', compact('lead'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Leads $lead)
    {
        $validated = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'ciudad' => 'nullable|string|max:255',
            'nivel_buceo' => 'nullable|in:OW,AOW,Rescue,Divemaster,Nitrox,Otro',
            'certificadora' => 'nullable|in:PADI,SSI,NAUI,TDI,Otro',
            'estado_crm' => 'in:Inscrito,Caliente,Tibio,Frío,Descartado',
            'equipo_propio' => 'boolean',
            'num_inmersiones' => 'integer|min:0',
            'tiene_acompanante' => 'boolean',
            'tipo_habitacion' => 'nullable|in:Sencilla,Doble,Triple',
            'fecha_nacimiento' => 'nullable|date',
            'notas' => 'nullable|string',
        ]);

        $lead->update($validated);

        return redirect()->route('leads.show', $lead)->with('success', 'Lead actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Leads $lead)
    {
        $lead->delete();
        return redirect()->route('leads.index')->with('success', 'Lead eliminado exitosamente.');
    }
}
