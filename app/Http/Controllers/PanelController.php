<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\IaInteraccion;
use App\Models\Oferta;
use App\Models\Postulacion;
use App\Models\Usuario;

class PanelController extends Controller
{
    // Cada rol ve un resumen distinto
    public function index()
    {
        $u = auth()->user();

        if ($u->esAdmin()) {
            $datos = [
                'empresas' => Empresa::count(),
                'usuarios' => Usuario::count(),
                'ofertas' => Oferta::count(),
                'interacciones' => IaInteraccion::count(),
                'ultimas' => IaInteraccion::with('oferta')->orderByDesc('id_interaccion')->limit(6)->get(),
            ];
        } elseif ($u->esReclutador()) {
            $ofertas = Oferta::where('id_empresa', $u->id_empresa)->withCount('postulaciones')->get();
            $datos = [
                'ofertas' => $ofertas,
                'activas' => $ofertas->where('estado', 'Activa')->count(),
                'postulaciones' => $ofertas->sum('postulaciones_count'),
                'sinScore' => Postulacion::whereIn('id_oferta', $ofertas->pluck('id_oferta'))->whereNull('score_matching')->count(),
            ];
        } else {
            $perfil = $u->perfil;
            $datos = [
                'perfil' => $perfil,
                'postulaciones' => $perfil ? $perfil->postulaciones()->with('oferta.empresa')->get() : collect(),
                'ofertasActivas' => Oferta::where('estado', 'Activa')->count(),
            ];
        }

        return view('panel', $datos);
    }
}
