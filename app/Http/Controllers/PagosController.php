<?php

namespace App\Http\Controllers;

use App\Models\Pagos;
use App\Models\Leads;
use App\Models\Viajes;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PagosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Pagos::with('lead', 'viaje');

        if ($request->filled('estado')) {
            $query->where('estado_pago', $request->query('estado'));
        }

        $pagos = $query->paginate(15)->withQueryString();
        return view('pagos.index', compact('pagos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $leads = Leads::all();
        $viajes = Viajes::all();
        $selectedLeadId = $request->query('lead_id');

        return view('pagos.create', compact('leads', 'viajes', 'selectedLeadId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'viaje_id' => 'required|exists:viajes,id',
            'cuota_reserva' => 'nullable|numeric|min:0',
            'segundo_pago' => 'nullable|numeric|min:0',
            'saldo_final' => 'nullable|numeric|min:0',
            'fecha_pago_reserva' => 'nullable|date',
            'fecha_segundo_pago' => 'nullable|date',
            'fecha_saldo' => 'nullable|date',
            'estado_pago' => 'in:Pendiente,Pagado,Atrasado',
            'notas' => 'nullable|string',
        ]);

        $validated['estado_pago'] = $validated['estado_pago'] ?? 'Pendiente';

        $totalPagado = 0;
        if (! empty($validated['fecha_pago_reserva'])) {
            $totalPagado += $validated['cuota_reserva'] ?? 0;
        }
        if (! empty($validated['fecha_segundo_pago'])) {
            $totalPagado += $validated['segundo_pago'] ?? 0;
        }
        if (! empty($validated['fecha_saldo'])) {
            $totalPagado += $validated['saldo_final'] ?? 0;
        }

        $this->validateSaldoFinal($validated);

        $validated['total_pagado'] = $totalPagado;

        Pagos::create($validated);

        return redirect()->route('pagos.index')->with('success', 'Pago registrado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pagos $pago)
    {
        $pago->load('lead', 'viaje');
        return view('pagos.show', compact('pago'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pagos $pago)
    {
        $leads = Leads::all();
        $viajes = Viajes::all();
        return view('pagos.edit', compact('pago', 'leads', 'viajes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pagos $pago)
    {
        $validated = $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'viaje_id' => 'required|exists:viajes,id',
            'cuota_reserva' => 'nullable|numeric|min:0',
            'segundo_pago' => 'nullable|numeric|min:0',
            'saldo_final' => 'nullable|numeric|min:0',
            'fecha_pago_reserva' => 'nullable|date',
            'fecha_segundo_pago' => 'nullable|date',
            'fecha_saldo' => 'nullable|date',
            'estado_pago' => 'in:Pendiente,Pagado,Atrasado',
            'notas' => 'nullable|string',
        ]);

        $totalPagado = 0;
        if (! empty($validated['fecha_pago_reserva'])) {
            $totalPagado += $validated['cuota_reserva'] ?? 0;
        }
        if (! empty($validated['fecha_segundo_pago'])) {
            $totalPagado += $validated['segundo_pago'] ?? 0;
        }
        if (! empty($validated['fecha_saldo'])) {
            $totalPagado += $validated['saldo_final'] ?? 0;
        }

        $this->validateSaldoFinal($validated);

        $validated['total_pagado'] = $totalPagado;

        $pago->update($validated);

        return redirect()->route('pagos.show', $pago)->with('success', 'Pago actualizado exitosamente.');
    }

    /**
     * Validar el saldo final respecto al total del viaje.
     */
    private function validateSaldoFinal(array $validated)
    {
        if (! isset($validated['saldo_final']) || $validated['saldo_final'] === null) {
            return;
        }

        $viaje = Viajes::find($validated['viaje_id']);
        if (! $viaje) {
            return;
        }

        $totalViaje = $viaje->costo_reserva + $viaje->segundo_pago + $viaje->saldo_final;
        if ($validated['saldo_final'] > $totalViaje) {
            throw ValidationException::withMessages([
                'saldo_final' => 'El saldo final no puede ser mayor al total del viaje.',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pagos $pago)
    {
        $pago->delete();
        return redirect()->route('pagos.index')->with('success', 'Pago eliminado exitosamente.');
    }
}
