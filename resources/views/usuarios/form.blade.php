@extends('layouts.app')
@section('titulo', $usuario->exists ? 'Editar usuario' : 'Nuevo usuario')

@section('contenido')
<div class="cabecera"><div><h1>{{ $usuario->exists ? 'Editar usuario' : 'Nuevo usuario' }}</h1></div></div>

<div class="caja">
    <form method="POST" action="{{ $usuario->exists ? '/usuarios/' . $usuario->id_usuario : '/usuarios' }}" class="form">
        @csrf
        @if ($usuario->exists) @method('PUT') @endif
        <div><label>Nombres</label><input name="nombres" value="{{ old('nombres', $usuario->nombres) }}" required></div>
        <div><label>Apellidos</label><input name="apellidos" value="{{ old('apellidos', $usuario->apellidos) }}" required></div>
        <div><label>Correo</label><input type="email" name="correo" value="{{ old('correo', $usuario->correo) }}" required></div>
        <div>
            <label>Contraseña <small>{{ $usuario->exists ? '(dejar vacío para no cambiarla)' : '(mín. 8 caracteres)' }}</small></label>
            <input type="password" name="contrasena" autocomplete="new-password">
        </div>
        <div>
            <label>Rol</label>
            <select name="id_rol" {{ $usuario->exists ? 'disabled' : '' }}>
                @foreach ($roles as $r)
                    <option value="{{ $r->id_rol }}" {{ old('id_rol', $usuario->id_rol) == $r->id_rol ? 'selected' : '' }}>{{ $r->nombre_rol }}</option>
                @endforeach
            </select>
            @if ($usuario->exists)<div class="ayuda">El rol no se cambia después de crear la cuenta.</div>@endif
        </div>
        <div>
            <label>Empresa <small>(solo reclutadores)</small></label>
            <select name="id_empresa">
                <option value="">Ninguna</option>
                @foreach ($empresas as $e)
                    <option value="{{ $e->id_empresa }}" {{ old('id_empresa', $usuario->id_empresa) == $e->id_empresa ? 'selected' : '' }}>{{ $e->razon_social }}</option>
                @endforeach
            </select>
            @error('id_empresa')<div class="error-campo">{{ $message }}</div>@enderror
        </div>
        <div class="completo">
            <label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="activo" value="1" {{ old('activo', $usuario->activo) ? 'checked' : '' }}> Cuenta activa</label>
        </div>
        <div class="completo acciones">
            <button class="boton">Guardar</button>
            <a href="/usuarios" class="boton claro">Cancelar</a>
        </div>
    </form>
</div>
@endsection
