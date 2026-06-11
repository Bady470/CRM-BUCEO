<?php

namespace App\Http\Controllers;

use App\Models\Leads;
use App\Models\User;
use App\Notifications\LeadEstadoCambiado;
use Illuminate\Http\Request;

class LeadsController extends Controller
{
    public function index()
    {
        $leads = Leads::paginate(15);
        return view('leads.index', compact('leads'));
    }

    public function kanban()
    {
        $leads = Leads::all();
        $estados = ['Inscrito', 'Caliente', 'Tibio', 'Frío', 'Descartado'];
        $columnas = [];
        foreach ($estados as $estado) {
            $columnas[$estado] = $leads->where('estado_crm', $estado);
        }
        return view('leads.kanban', compact('columnas', 'estados'));
    }

    public function kanbanUpdate(Request $request)
    {
        $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'estado_crm' => 'required|in:Inscrito,Caliente,Tibio,Frío,Descartado',
        ]);

        $lead = Leads::findOrFail($request->lead_id);
        $estadoAnterior = $lead->estado_crm;
        $lead->update(['estado_crm' => $request->estado_crm]);

        if ($estadoAnterior !== $request->estado_crm) {
            foreach (User::all() as $user) {
                $user->notify(new LeadEstadoCambiado($lead, $estadoAnterior, $request->estado_crm));
            }
        }

        return response()->json(['success' => true]);
    }

    public function create()
    {
        return view('leads.create');
    }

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

    public function show(Leads $lead)
    {
        return view('leads.show', compact('lead'));
    }

    public function edit(Leads $lead)
    {
        return view('leads.edit', compact('lead'));
    }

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

        $estadoAnterior = $lead->estado_crm;
        $lead->update($validated);

        if ($estadoAnterior !== $validated['estado_crm']) {
            foreach (User::all() as $user) {
                $user->notify(new LeadEstadoCambiado($lead, $estadoAnterior, $validated['estado_crm']));
            }
        }

        return redirect()->route('leads.show', $lead)->with('success', 'Lead actualizado exitosamente.');
    }

    public function destroy(Leads $lead)
    {
        $lead->delete();
        return redirect()->route('leads.index')->with('success', 'Lead eliminado exitosamente.');
    }
}
