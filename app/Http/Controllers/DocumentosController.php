<?php

namespace App\Http\Controllers;

use App\Models\Documentos;
use App\Models\Leads;
use App\Models\Viajes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $documentos = Documentos::with('lead', 'viaje')->paginate(15);
        return view('documentos.index', compact('documentos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $leads = Leads::all();
        $viajes = Viajes::all();
        return view('documentos.create', compact('leads', 'viajes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'viaje_id' => 'required|exists:viajes,id',
            'tipo_documento' => 'nullable|in:Certificado Buceo,Seguro DAN,Formulario Médico,Tiquete Aéreo',
            'estado_documento' => 'in:Entregado,Pendiente,Falta',
            'archivo_path' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
            'fecha_entrega' => 'nullable|date',
            'notas' => 'nullable|string',
        ]);

        if ($request->hasFile('archivo_path')) {
            $validated['archivo_path'] = $request->file('archivo_path')->store('documentos', 'public');
        }

        Documentos::create($validated);

        return redirect()->route('documentos.index')->with('success', 'Documento registrado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Documentos $documento)
    {
        $documento->load('lead', 'viaje');
        return view('documentos.show', compact('documento'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Documentos $documento)
    {
        $leads = Leads::all();
        $viajes = Viajes::all();
        return view('documentos.edit', compact('documento', 'leads', 'viajes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Documentos $documento)
    {
        $validated = $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'viaje_id' => 'required|exists:viajes,id',
            'tipo_documento' => 'nullable|in:Certificado Buceo,Seguro DAN,Formulario Médico,Tiquete Aéreo',
            'estado_documento' => 'in:Entregado,Pendiente,Falta',
            'archivo_path' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
            'fecha_entrega' => 'nullable|date',
            'notas' => 'nullable|string',
        ]);

        if ($request->hasFile('archivo_path')) {
            $validated['archivo_path'] = $request->file('archivo_path')->store('documentos', 'public');
        }

        $documento->update($validated);

        return redirect()->route('documentos.show', $documento)->with('success', 'Documento actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Documentos $documento)
    {
        $documento->delete();
        return redirect()->route('documentos.index')->with('success', 'Documento eliminado exitosamente.');
    }
}
