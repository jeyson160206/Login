<?php

namespace App\Http\Controllers;

use App\Models\ReparacionContable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReparacionesContablesController extends Controller
{
    public function index(Request $request)
    {
        $query = ReparacionContable::query();

        if ($request->filled('tecnico')) {
            $query->where('tecnico', 'like', '%' . $request->tecnico . '%');
        }
        if ($request->filled('desde')) {
            $query->whereDate('fecha_reparacion', '>=', $request->desde);
        }
        if ($request->filled('hasta')) {
            $query->whereDate('fecha_reparacion', '<=', $request->hasta);
        }

        $reparaciones = $query->latest()->paginate(15)->withQueryString();

        return view('reparaciones-contables.index', compact('reparaciones'));
    }

    public function create()
    {
        return view('reparaciones-contables.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ticket_id' => ['required', 'integer'],
            'tecnico' => ['nullable', 'string', 'max:255'],
            'repuesto_usado' => ['nullable', 'string', 'max:255'],
            'costo_repuesto' => ['required', 'numeric', 'min:0'],
            'fecha_reparacion' => ['nullable', 'date'],
            'ingresos_ticket' => ['nullable', 'numeric', 'min:0'],
            'estado' => ['nullable', 'string', 'max:100'],
        ]);

        $rep = ReparacionContable::create($data);

        return redirect()->route('reparaciones-contables.index')->with('status', 'Reparación creada correctamente');
    }

    public function show(ReparacionContable $reparaciones_contable)
    {
        return view('reparaciones-contables.show', ['reparacion' => $reparaciones_contable]);
    }

    public function edit(ReparacionContable $reparaciones_contable)
    {
        return view('reparaciones-contables.edit', ['reparacion' => $reparaciones_contable]);
    }

    public function update(Request $request, ReparacionContable $reparaciones_contable)
    {
        $data = $request->validate([
            'ticket_id' => ['required', 'integer'],
            'tecnico' => ['nullable', 'string', 'max:255'],
            'repuesto_usado' => ['nullable', 'string', 'max:255'],
            'costo_repuesto' => ['required', 'numeric', 'min:0'],
            'fecha_reparacion' => ['nullable', 'date'],
            'ingresos_ticket' => ['nullable', 'numeric', 'min:0'],
            'estado' => ['nullable', 'string', 'max:100'],
        ]);

        $reparaciones_contable->update($data);

        return redirect()->route('reparaciones-contables.index')->with('status', 'Reparación actualizada correctamente');
    }

    public function destroy(ReparacionContable $reparaciones_contable)
    {
        $reparaciones_contable->delete();
        return redirect()->route('reparaciones-contables.index')->with('status', 'Reparación eliminada correctamente');
    }
}
