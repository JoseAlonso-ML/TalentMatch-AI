<?php

namespace App\Http\Controllers;

use App\Models\Experiencia;
use App\Models\Formacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// Perfil profesional del Postulante (CV)
class PerfilController extends Controller
{
    private function perfil()
    {
        return auth()->user()->perfil()->firstOrCreate([], ['titular' => 'Perfil por completar']);
    }

    public function edit()
    {
        $perfil = $this->perfil()->load('experiencias', 'formaciones');
        return view('perfil.edit', compact('perfil'));
    }

    public function update(Request $request)
    {
        $datos = $request->validate([
            'titular' => 'required|max:150',
            'habilidades' => 'required|min:5|max:2000',
            'expectativa_laboral' => 'nullable|max:1000',
            'cv' => 'nullable|file|mimes:pdf|max:3072', // solo PDF hasta 3 MB
        ], [
            'habilidades.required' => 'Escribe tus habilidades separadas por comas (se usan para el matching).',
            'cv.mimes' => 'El CV debe ser un archivo PDF.',
            'cv.max' => 'El CV puede pesar maximo 3 MB.',
        ]);

        $perfil = $this->perfil();

        if ($request->hasFile('cv')) {
            // se guarda en storage privado, no en public/
            if ($perfil->archivo_cv) {
                Storage::disk('local')->delete($perfil->archivo_cv);
            }
            $datos['archivo_cv'] = $request->file('cv')->store('cv', 'local');
        }
        unset($datos['cv']);

        $perfil->update($datos);
        return redirect('/perfil')->with('ok', 'Perfil actualizado.');
    }

    public function descargarCv()
    {
        $perfil = $this->perfil();
        if (!$perfil->archivo_cv || !Storage::disk('local')->exists($perfil->archivo_cv)) {
            abort(404);
        }
        return Storage::disk('local')->download($perfil->archivo_cv, 'mi_cv.pdf');
    }

    public function guardarExperiencia(Request $request)
    {
        $datos = $request->validate([
            'empresa' => 'required|max:150',
            'puesto' => 'required|max:150',
            'descripcion' => 'nullable|max:1000',
            'fecha_inicio' => 'required|date|before_or_equal:today',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio|before_or_equal:today',
        ], ['fecha_fin.after_or_equal' => 'La fecha de fin no puede ser anterior a la de inicio.']);

        $this->perfil()->experiencias()->create($datos);
        return redirect('/perfil#experiencia')->with('ok', 'Experiencia agregada.');
    }

    public function eliminarExperiencia($id)
    {
        // solo puede borrar SUS registros
        Experiencia::where('id_experiencia', $id)->where('id_perfil', $this->perfil()->id_perfil)->firstOrFail()->delete();
        return redirect('/perfil#experiencia')->with('ok', 'Experiencia eliminada.');
    }

    public function guardarFormacion(Request $request)
    {
        $datos = $request->validate([
            'institucion' => 'required|max:150',
            'grado_obtenido' => 'required|max:100',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ], ['fecha_fin.after_or_equal' => 'La fecha de fin no puede ser anterior a la de inicio.']);

        $this->perfil()->formaciones()->create($datos);
        return redirect('/perfil#formacion')->with('ok', 'Formacion agregada.');
    }

    public function eliminarFormacion($id)
    {
        Formacion::where('id_formacion', $id)->where('id_perfil', $this->perfil()->id_perfil)->firstOrFail()->delete();
        return redirect('/perfil#formacion')->with('ok', 'Formacion eliminada.');
    }
}
