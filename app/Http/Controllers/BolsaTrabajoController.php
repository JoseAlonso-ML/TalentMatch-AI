<?php

namespace App\Http\Controllers;

use App\Models\Oferta;
use App\Models\Postulacion;
use Illuminate\Http\Request;

// Ofertas visibles para el Postulante y sus postulaciones
class BolsaTrabajoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim($request->buscar ?? '');

        $ofertas = Oferta::with('empresa')->where('estado', 'Activa')
            ->when($buscar, function ($q) use ($buscar) {
                $q->where(function ($q) use ($buscar) {
                    $q->where('titulo', 'like', "%$buscar%")->orWhere('requisitos_tecnicos', 'like', "%$buscar%");
                });
            })
            ->when($request->modalidad, fn ($q) => $q->where('modalidad', $request->modalidad))
            ->orderByDesc('id_oferta')->get();

        $postuladas = auth()->user()->perfil?->postulaciones()->pluck('id_oferta')->all() ?? [];

        return view('bolsa.index', compact('ofertas', 'buscar', 'postuladas'));
    }

    public function show(Oferta $oferta)
    {
        if ($oferta->estado != 'Activa') {
            abort(404);
        }
        $yaPostulo = Postulacion::where('id_oferta', $oferta->id_oferta)
            ->where('id_perfil', auth()->user()->perfil?->id_perfil)->exists();

        return view('bolsa.show', compact('oferta', 'yaPostulo'));
    }

    public function postular(Oferta $oferta)
    {
        $perfil = auth()->user()->perfil;

        if ($oferta->estado != 'Activa') {
            return back()->with('error', 'La oferta ya no recibe postulaciones.');
        }
        // regla: el perfil debe tener habilidades, sin eso la IA no puede evaluar
        if (!$perfil || empty($perfil->habilidades)) {
            return redirect('/perfil')->with('error', 'Completa tus habilidades antes de postular.');
        }
        if (Postulacion::where('id_oferta', $oferta->id_oferta)->where('id_perfil', $perfil->id_perfil)->exists()) {
            return back()->with('error', 'Ya postulaste a esta oferta.');
        }

        Postulacion::create(['id_oferta' => $oferta->id_oferta, 'id_perfil' => $perfil->id_perfil]);
        return redirect('/mis-postulaciones')->with('ok', 'Postulacion enviada a ' . $oferta->empresa->razon_social . '.');
    }

    public function misPostulaciones()
    {
        $postulaciones = auth()->user()->perfil?->postulaciones()->with('oferta.empresa')
            ->orderByDesc('id_postulacion')->get() ?? collect();

        return view('bolsa.mis_postulaciones', compact('postulaciones'));
    }

    // retirar: solo si es suya y sigue Pendiente
    public function retirar(Postulacion $postulacion)
    {
        if ($postulacion->id_perfil != auth()->user()->perfil?->id_perfil) {
            abort(403);
        }
        if ($postulacion->estado != 'Pendiente') {
            return back()->with('error', 'Solo puedes retirar postulaciones en estado Pendiente.');
        }
        $postulacion->delete();
        return back()->with('ok', 'Postulacion retirada.');
    }
}
