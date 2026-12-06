<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function formLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $datos = $request->validate([
            'correo' => 'required|email',
            'password' => 'required',
        ], [
            'correo.required' => 'Ingresa tu correo.',
            'correo.email' => 'El correo no tiene un formato valido.',
            'password.required' => 'Ingresa tu contraseña.',
        ]);

        // Auth::attempt busca por correo y compara la contraseña con el hash bcrypt
        $credenciales = ['correo' => $datos['correo'], 'password' => $datos['password'], 'activo' => true];

        if (Auth::attempt($credenciales, $request->boolean('recordar'))) {
            $request->session()->regenerate(); // evita fijacion de sesion
            return redirect()->intended('/panel');
        }

        return back()->withErrors(['correo' => 'Correo o contraseña incorrectos, o la cuenta esta inactiva.'])
                     ->onlyInput('correo');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('ok', 'Cerraste sesion.');
    }

    public function formRegistro()
    {
        return view('auth.registro');
    }

    // Registro publico: solo crea cuentas de Postulante
    public function registro(Request $request)
    {
        $datos = $request->validate([
            'nombres' => 'required|max:100',
            'apellidos' => 'required|max:100',
            'correo' => 'required|email|max:100|unique:usuarios,correo',
            'password' => 'required|min:8|confirmed',
            'titular' => 'required|max:150',
        ], [
            'correo.unique' => 'Ya existe una cuenta con ese correo.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'required' => 'El campo :attribute es obligatorio.',
        ]);

        // usuario y perfil se crean juntos o ninguno
        $usuario = DB::transaction(function () use ($datos) {
            $usuario = Usuario::create([
                'id_rol' => Rol::POSTULANTE,
                'nombres' => $datos['nombres'],
                'apellidos' => $datos['apellidos'],
                'correo' => strtolower($datos['correo']),
                'contrasena' => $datos['password'], // el cast 'hashed' lo convierte a bcrypt
            ]);

            Perfil::create(['id_usuario' => $usuario->id_usuario, 'titular' => $datos['titular']]);

            return $usuario;
        });

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect('/perfil')->with('ok', 'Cuenta creada. Completa tu perfil para postular.');
    }
}
