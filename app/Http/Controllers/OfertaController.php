<?php

namespace App\Http\Controllers;

use App\Models\Oferta;
use App\Services\Matching\ServicioMatching;
use Illuminate\Http\Request;

// CRUD de ofertas (Reclutador). Cada reclutador solo ve las ofertas de SU empresa.
class OfertaController extends Controller
{
    public function index(Request $request)
    {
        $ofertas = Oferta::where('id_empresa', auth()->user()->id_empresa)
            ->withCount('postulaciones')
            ->when($request->estado, fn ($q) => $q->where('estado', $request->estado))
            ->orderByDesc('id_oferta')->get();

        return view('ofertas.index', compact('ofertas'));
    }

    public function create()
    {
        return view('ofertas.form', ['oferta' => new Oferta(['modalidad' => 'Presencial', 'estado' => 'Activa'])]);
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);
        $datos['id_empresa'] = auth()->user()->id_empresa;
        $datos['id_reclutador'] = auth()->id();

        $oferta = Oferta::create($datos);
        return redirect('/ofertas/' . $oferta->id_oferta)->with('ok', 'Oferta publicada.');
    }

    // Detalle de la oferta + ranking de postulantes
    public function show(Oferta $oferta)
    {
        $this->autorizar($oferta);

        $postulaciones = $oferta->postulaciones()->with('perfil.usuario')
            ->orderByRaw('score_matching IS NULL')   // los que no tienen score van al final
            ->orderByDesc('score_matching')
            ->get();

        return view('ofertas.show', [
            'oferta' => $oferta,
            'postulaciones' => $postulaciones,
            'metodos' => ServicioMatching::METODOS,
            'iaConfigurada' => !empty(config('services.gemini.api_key')),
        ]);
    }

    public function edit(Oferta $oferta)
    {
        $this->autorizar($oferta);
        return view('ofertas.form', compact('oferta'));
    }

    public function update(Request $request, Oferta $oferta)
    {
        $this->autorizar($oferta);
        $oferta->update($this->validar($request));
        return redirect('/ofertas/' . $oferta->id_oferta)->with('ok', 'Oferta actualizada.');
    }

    public function destroy(Oferta $oferta)
    {
        $this->autorizar($oferta);

        // regla: si ya tiene postulantes no se borra, se cierra
        if ($oferta->postulaciones()->exists()) {
            $oferta->update(['estado' => 'Cerrada']);
            return redirect('/ofertas')->with('ok', 'La oferta tiene postulaciones: se cerro en lugar de eliminarla.');
        }

        $oferta->delete();
        return redirect('/ofertas')->with('ok', 'Oferta eliminada.');
    }

    private function autorizar(Oferta $oferta)
    {
        if ($oferta->id_empresa != auth()->user()->id_empresa) {
            abort(403, 'Esta oferta pertenece a otra empresa.');
        }
    }

    private function validar(Request $request)
    {
        return $request->validate([
            'titulo' => 'required|max:150',
            'area_departamento' => 'nullable|max:100',
            'descripcion' => 'required|min:30|max:3000',
            'requisitos_tecnicos' => 'required|min:10|max:2000',
            'modalidad' => 'required|in:Presencial,Remoto,Híbrido',
            'estado' => 'required|in:Activa,Cerrada',
        ], [
            'descripcion.min' => 'Describe el puesto con al menos 30 caracteres.',
            'requisitos_tecnicos.min' => 'Escribe los requisitos separados por comas.',
            'required' => 'El campo :attribute es obligatorio.',
        ], ['requisitos_tecnicos' => 'requisitos tecnicos']);
    }
}
