<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// CRUD de empresas (Administrador)
class EmpresaController extends Controller
{
    private $mensajes = [
        'ruc.digits' => 'El RUC debe tener exactamente 11 digitos.',
        'ruc.unique' => 'Ya existe una empresa con ese RUC.',
        'ruc.starts_with' => 'El RUC de una empresa debe empezar con 10 o 20.',
        'required' => 'El campo :attribute es obligatorio.',
    ];

    public function index(Request $request)
    {
        $buscar = trim($request->buscar ?? '');

        $empresas = Empresa::withCount('ofertas', 'reclutadores')
            ->when($buscar, function ($q) use ($buscar) {
                $q->where('razon_social', 'like', "%$buscar%")->orWhere('ruc', $buscar);
            })
            ->orderBy('razon_social')
            ->paginate(10)->withQueryString();

        return view('empresas.index', compact('empresas', 'buscar'));
    }

    public function create()
    {
        return view('empresas.form', ['empresa' => new Empresa()]);
    }

    public function store(Request $request)
    {
        Empresa::create($this->validar($request));
        return redirect('/empresas')->with('ok', 'Empresa registrada correctamente.');
    }

    public function edit(Empresa $empresa)
    {
        return view('empresas.form', compact('empresa'));
    }

    public function update(Request $request, Empresa $empresa)
    {
        $empresa->update($this->validar($request, $empresa->id_empresa));
        return redirect('/empresas')->with('ok', 'Empresa actualizada.');
    }

    public function destroy(Empresa $empresa)
    {
        // regla de negocio: no se elimina una empresa que ya publico ofertas
        if ($empresa->ofertas()->exists()) {
            return back()->with('error', 'No se puede eliminar: la empresa tiene ofertas publicadas.');
        }
        $empresa->delete();
        return redirect('/empresas')->with('ok', 'Empresa eliminada.');
    }

    private function validar(Request $request, $id = null)
    {
        return $request->validate([
            'razon_social' => 'required|max:150',
            'ruc' => ['required', 'digits:11', 'starts_with:10,20', Rule::unique('empresas', 'ruc')->ignore($id, 'id_empresa')],
            'sector' => 'nullable|max:100',
            'descripcion' => 'nullable|max:1000',
        ], $this->mensajes, ['razon_social' => 'razon social']);
    }
}
