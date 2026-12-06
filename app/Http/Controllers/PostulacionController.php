<?php

namespace App\Http\Controllers;

use App\Models\IaInteraccion;
use App\Models\Oferta;
use App\Models\Postulacion;
use App\Services\Matching\ServicioMatching;
use Illuminate\Http\Request;

// Acciones del Reclutador sobre las postulaciones
class PostulacionController extends Controller
{
    // Ejecuta el matching (linea base o IA) para todas las postulaciones de la oferta
    public function matching(Request $request, Oferta $oferta, ServicioMatching $servicio)
    {
        $this->autorizar($oferta);

        $datos = $request->validate([
            'metodo' => 'required|in:' . implode(',', array_keys(ServicioMatching::METODOS)),
        ]);

        if ($oferta->postulaciones()->count() == 0) {
            return back()->with('error', 'La oferta todavia no tiene postulaciones.');
        }

        $r = $servicio->rankearOferta($datos['metodo'], $oferta);

        if ($r['errores']) {
            return back()->with('error', "Se evaluaron {$r['ok']} postulaciones. Error: " . $r['errores'][0]);
        }

        return back()->with('ok', "Ranking calculado con " . ServicioMatching::METODOS[$datos['metodo']]
                                 . " para {$r['ok']} postulaciones.");
    }

    // Detalle: perfil del postulante + evaluaciones registradas
    public function show(Postulacion $postulacion)
    {
        $this->autorizar($postulacion->oferta);
        $postulacion->load('perfil.usuario', 'perfil.experiencias', 'perfil.formaciones', 'oferta');

        $evaluaciones = IaInteraccion::where('id_postulacion', $postulacion->id_postulacion)
            ->orderByDesc('id_interaccion')->get();

        return view('postulaciones.show', compact('postulacion', 'evaluaciones'));
    }

    public function cambiarEstado(Request $request, Postulacion $postulacion)
    {
        $this->autorizar($postulacion->oferta);

        $datos = $request->validate([
            'estado' => 'required|in:' . implode(',', Postulacion::ESTADOS),
        ]);

        $postulacion->update($datos);
        return back()->with('ok', 'Estado actualizado a ' . $datos['estado'] . '.');
    }

    private function autorizar(Oferta $oferta)
    {
        if ($oferta->id_empresa != auth()->user()->id_empresa) {
            abort(403, 'Esta oferta pertenece a otra empresa.');
        }
    }
}
