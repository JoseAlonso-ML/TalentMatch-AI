@extends('layouts.app')
@section('titulo', 'Usuarios')

@section('contenido')
<div class="cabecera">
    <div><h1>Usuarios</h1><p>Cuentas y roles de acceso (RBAC).</p></div>
    <a href="/usuarios/create" class="boton">Nuevo usuario</a>
</div>

<div class="caja">
    <form class="filtros" method="GET">
        <select name="rol" onchange="this.form.submit()">
            <option value="">Todos los roles</option>
            @foreach ($roles as $r)
                <option value="{{ $r->id_rol }}" {{ $rol == $r->id_rol ? 'selected' : '' }}>{{ $r->nombre_rol }}</option>
            @endforeach
        </select>
    </form>
    <div class="tabla">
        <table>
            <tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Empresa</th><th>Estado</th><th></th></tr>
            @foreach ($usuarios as $usr)
                <tr>
                    <td><strong>{{ $usr->nombreCompleto() }}</strong></td>
                    <td>{{ $usr->correo }}</td>
                    <td><span class="etiqueta azul">{{ $usr->rol->nombre_rol }}</span></td>
                    <td>{{ $usr->empresa->razon_social ?? '-' }}</td>
                    <td><span class="etiqueta {{ $usr->activo ? 'verde' : 'gris' }}">{{ $usr->activo ? 'Activo' : 'Inactivo' }}</span></td>
                    <td>
                        <div class="acciones">
                            <a href="/usuarios/{{ $usr->id_usuario }}/edit" class="boton chico claro">Editar</a>
                            @if ($usr->id_usuario != auth()->id())
                                <form method="POST" action="/usuarios/{{ $usr->id_usuario }}" onsubmit="return confirm('¿Eliminar a {{ $usr->correo }}?')">
                                    @csrf @method('DELETE')
                                    <button class="boton chico peligro">Eliminar</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
    <div class="paginacion">{{ $usuarios->links() }}</div>
</div>
@endsection
