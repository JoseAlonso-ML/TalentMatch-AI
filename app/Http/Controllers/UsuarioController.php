<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Perfil;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

// Gestion de usuarios (Administrador)
class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $rol = $request->rol;

        $usuarios = Usuario::with('rol', 'empresa')
            ->when($rol, fn ($q) => $q->where('id_rol', $rol))
            ->orderBy('id_rol')->orderBy('apellidos')
            ->paginate(12)->withQueryString();

        return view('usuarios.index', ['usuarios' => $usuarios, 'roles' => Rol::all(), 'rol' => $rol]);
    }

    public function create()
    {
        return view('usuarios.form', ['usuario' => new Usuario(['activo' => true]), 'roles' => Rol::all(), 'empresas' => Empresa::orderBy('razon_social')->get()]);
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);

        DB::transaction(function () use ($datos) {
            $usuario = Usuario::create($datos);
            if ($usuario->esPostulante()) {
                Perfil::create(['id_usuario' => $usuario->id_usuario, 'titular' => 'Perfil por completar']);
            }
        });

        return redirect('/usuarios')->with('ok', 'Usuario creado.');
    }

    public function edit(Usuario $usuario)
    {
        return view('usuarios.form', ['usuario' => $usuario, 'roles' => Rol::all(), 'empresas' => Empresa::orderBy('razon_social')->get()]);
    }

    public function update(Request $request, Usuario $usuario)
    {
        $datos = $this->validar($request, $usuario);

        if (empty($datos['contrasena'])) {
            unset($datos['contrasena']); // si se deja vacia, se mantiene la actual
        }
        // el rol no se cambia al editar (evita perfiles huerfanos)
        unset($datos['id_rol']);

        if ($usuario->id_usuario == auth()->id() && empty($datos['activo'])) {
            return back()->with('error', 'No puedes desactivar tu propia cuenta.');
        }

        $usuario->update($datos);
        return redirect('/usuarios')->with('ok', 'Usuario actualizado.');
    }

    public function destroy(Usuario $usuario)
    {
        if ($usuario->id_usuario == auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta.');
        }
        // un reclutador con ofertas no se borra: se desactiva
        if ($usuario->esReclutador() && \App\Models\Oferta::where('id_reclutador', $usuario->id_usuario)->exists()) {
            $usuario->update(['activo' => false]);
            return back()->with('ok', 'El reclutador tiene ofertas publicadas: se desactivo en lugar de eliminarlo.');
        }
        $usuario->delete();
        return redirect('/usuarios')->with('ok', 'Usuario eliminado.');
    }

    private function validar(Request $request, Usuario $usuario = null)
    {
        $datos = $request->validate([
            'id_rol' => $usuario ? 'nullable' : 'required|exists:roles,id_rol',
            'id_empresa' => 'nullable|exists:empresas,id_empresa',
            'nombres' => 'required|max:100',
            'apellidos' => 'required|max:100',
            'correo' => ['required', 'email', 'max:100', Rule::unique('usuarios', 'correo')->ignore($usuario?->id_usuario, 'id_usuario')],
            'contrasena' => $usuario ? 'nullable|min:8' : 'required|min:8',
        ], [
            'correo.unique' => 'Ya existe un usuario con ese correo.',
            'contrasena.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'required' => 'El campo :attribute es obligatorio.',
        ], ['id_rol' => 'rol', 'contrasena' => 'contraseña']);

        $datos['activo'] = $request->boolean('activo');
        $rol = $usuario ? $usuario->id_rol : $datos['id_rol'];

        // regla: el reclutador debe pertenecer a una empresa; los demas no
        if ($rol == Rol::RECLUTADOR && empty($datos['id_empresa'])) {
            throw \Illuminate\Validation\ValidationException::withMessages(['id_empresa' => 'El reclutador debe pertenecer a una empresa.']);
        }
        if ($rol != Rol::RECLUTADOR) {
            $datos['id_empresa'] = null;
        }

        return $datos;
    }
}
