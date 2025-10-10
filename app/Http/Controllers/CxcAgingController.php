<?php

namespace App\Http\Controllers;

use App\Models\CxcAging;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CxcAgingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = CxcAging::query();

        if ($request->filled('area')) {
            $query->where('area', $request->area);
        }
        if ($request->filled('cliente')) {
            $query->where('cliente', 'like', '%'.$request->cliente.'%');
        }
        if ($request->filled('responsable')) {
            $query->where('responsable', $request->responsable);
        }

        $agings = $query->orderBy('fecha','desc')->get();

        // Para selects de filtro
        $areas = CxcAging::select('area')->distinct()->pluck('area')->filter()->values();
        $responsables = CxcAging::select('responsable')->distinct()->pluck('responsable')->filter()->values();

        return view('contabilidad.cxc_agings.index', compact('agings','areas','responsables'));
    }

    public function create()
    {
        // opcional: retorna datos para modal
        return response()->json(['ok' => true]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cliente' => 'required|string|max:255',
            'ticket' => 'required|string|max:255',
            'saldo' => 'required|numeric',
            'fecha' => 'required|date',
            'area' => 'required|string|max:255',
            'responsable' => 'required|string|max:255',
            'estado' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        CxcAging::create($request->only(['cliente','ticket','saldo','fecha','area','responsable','estado']));

        return redirect()->route('cxc-aging.index')->with('success','Registro creado.');
    }

    public function edit(CxcAging $cxcAging)
    {
        return response()->json($cxcAging);
    }

    public function update(Request $request, CxcAging $cxcAging)
    {
        $validator = Validator::make($request->all(), [
            'cliente' => 'required|string|max:255',
            'ticket' => 'required|string|max:255',
            'saldo' => 'required|numeric',
            'fecha' => 'required|date',
            'area' => 'required|string|max:255',
            'responsable' => 'required|string|max:255',
            'estado' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $cxcAging->update($request->only(['cliente','ticket','saldo','fecha','area','responsable','estado']));

        return redirect()->route('cxc-aging.index')->with('success','Registro actualizado.');
    }

    public function destroy(CxcAging $cxcAging)
    {
        $cxcAging->delete();
        return redirect()->route('cxc-aging.index')->with('success','Registro eliminado.');
    }

    // Export CSV
    public function exportCsv(Request $request)
    {
        $query = CxcAging::query();

        if ($request->filled('area')) {
            $query->where('area', $request->area);
        }
        if ($request->filled('cliente')) {
            $query->where('cliente', 'like', '%'.$request->cliente.'%');
        }
        if ($request->filled('responsable')) {
            $query->where('responsable', $request->responsable);
        }

        $filename = 'cxc_aging_'.now()->format('Ymd_His').'.csv';

        $response = new StreamedResponse(function() use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Cliente','Ticket','Saldo','Dias','0-30','31-60','61-90','>90','Estado','Fecha','Area','Responsable']);

            $query->orderBy('fecha','desc')->chunk(200, function($rows) use ($handle) {
                foreach ($rows as $row) {
                    $dias = Carbon::parse($row->fecha)->diffInDays(now());
                    $r0 = $r31 = $r61 = $r90 = 0;
                    if ($dias <= 30) $r0 = $row->saldo;
                    elseif ($dias <= 60) $r31 = $row->saldo;
                    elseif ($dias <= 90) $r61 = $row->saldo;
                    else $r90 = $row->saldo;

                    fputcsv($handle, [
                        $row->cliente,
                        $row->ticket,
                        $row->saldo,
                        $dias,
                        $r0,
                        $r31,
                        $r61,
                        $r90,
                        $row->estado,
                        $row->fecha->toDateString(),
                        $row->area,
                        $row->responsable,
                    ]);
                }
            });

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="'.$filename.'"');

        return $response;
    }

    // Agregado: método show (opcional, responde a la ruta resource::show)
    public function show(CxcAging $cxcAging)
    {
        // Redirige a índice mostrando mensaje; puede cambiarse para renderizar vista show.
        return redirect()->route('cxc-aging.index')->with('info', 'Use la opción Editar para modificar el registro.');
    }
}
