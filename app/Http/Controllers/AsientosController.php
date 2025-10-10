<?php

namespace App\Http\Controllers;

use App\Models\Asiento;
use Illuminate\Http\Request;

class AsientosController extends Controller
{
    public function index(Request $request)
    {
        $query = Asiento::query();

        if ($request->filled('tipo_evento')) {
            $query->where('tipo_evento', $request->tipo_evento);
        }
        if ($request->filled('desde')) {
            $query->whereDate('fecha', '>=', $request->desde);
        }
        if ($request->filled('hasta')) {
            $query->whereDate('fecha', '<=', $request->hasta);
        }

        $asientos = $query->latest('fecha')->paginate(15)->withQueryString();
        $tipos = ['pago','venta','consumo','recepcion','devolucion','cochera'];

        return view('asientos.index', compact('asientos', 'tipos'));
    }

    public function create()
    {
        $tipos = ['pago','venta','consumo','recepcion','devolucion','cochera'];
        return view('asientos.create', compact('tipos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tipo_evento' => ['required', 'in:pago,venta,consumo,recepcion,devolucion,cochera'],
            'fecha' => ['required', 'date'],
            'cuenta' => ['nullable', 'string', 'max:255'],
            'centro_costo' => ['nullable', 'string', 'max:255'],
            'referencia' => ['nullable', 'string', 'max:255'],
            'monto' => ['required', 'numeric'],
            'moneda' => ['required', 'string', 'max:10'],
            'tasa' => ['nullable', 'numeric'],
            'estado' => ['nullable', 'string', 'max:50'],
        ]);

        Asiento::create($data);

        return redirect()->route('asientos.index')->with('status', 'Asiento creado correctamente');
    }

    public function show(Asiento $asiento)
    {
        return view('asientos.show', compact('asiento'));
    }

    public function edit(Asiento $asiento)
    {
        $tipos = ['pago','venta','consumo','recepcion','devolucion','cochera'];
        return view('asientos.edit', compact('asiento', 'tipos'));
    }

    public function update(Request $request, Asiento $asiento)
    {
        $data = $request->validate([
            'tipo_evento' => ['required', 'in:pago,venta,consumo,recepcion,devolucion,cochera'],
            'fecha' => ['required', 'date'],
            'cuenta' => ['nullable', 'string', 'max:255'],
            'centro_costo' => ['nullable', 'string', 'max:255'],
            'referencia' => ['nullable', 'string', 'max:255'],
            'monto' => ['required', 'numeric'],
            'moneda' => ['required', 'string', 'max:10'],
            'tasa' => ['nullable', 'numeric'],
            'estado' => ['nullable', 'string', 'max:50'],
        ]);

        $asiento->update($data);

        return redirect()->route('asientos.index')->with('status', 'Asiento actualizado correctamente');
    }

    public function destroy(Asiento $asiento)
    {
        $asiento->delete();
        return redirect()->route('asientos.index')->with('status', 'Asiento eliminado correctamente');
    }
}
