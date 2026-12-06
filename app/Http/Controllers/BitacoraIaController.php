<?php

namespace App\Http\Controllers;

use App\Models\IaInteraccion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Registro de interacciones con la IA (para auditoria y evaluacion)
class BitacoraIaController extends Controller
{
    public function index(Request $request)
    {
        $interacciones = IaInteraccion::with('oferta')
            ->when($request->metodo, fn ($q) => $q->where('metodo', $request->metodo))
            ->when($request->estado, fn ($q) => $q->where('estado', $request->estado))
            ->orderByDesc('id_interaccion')
            ->paginate(15)->withQueryString();

        // resumen por metodo: cantidad, tiempo promedio y errores
        $resumen = IaInteraccion::select('metodo', 'modelo',
                DB::raw('COUNT(*) as total'),
                DB::raw('ROUND(AVG(tiempo_ms)) as tiempo_promedio'),
                DB::raw("SUM(estado = 'error') as errores"),
                DB::raw('ROUND(AVG(score), 2) as score_promedio'))
            ->groupBy('metodo', 'modelo')->get();

        return view('bitacora.index', compact('interacciones', 'resumen'));
    }

    public function show($id)
    {
        $i = IaInteraccion::with('oferta')->findOrFail($id);
        return view('bitacora.show', ['i' => $i]);
    }
}
