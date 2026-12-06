<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo') - TalentMatch AI</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@php $u = auth()->user(); @endphp
<div class="app">
    <aside class="lateral">
        <div class="marca">Talent<span>Match</span> AI<small>Grupo 05 · Aplicaciones Distribuidas I</small></div>

        <nav class="menu">
            <p>Menú</p>
            <a href="/panel" class="{{ request()->is('panel') ? 'activo' : '' }}">Panel</a>

            @if ($u->esAdmin())
                <a href="/empresas" class="{{ request()->is('empresas*') ? 'activo' : '' }}">Empresas</a>
                <a href="/usuarios" class="{{ request()->is('usuarios*') ? 'activo' : '' }}">Usuarios</a>
                <a href="/bitacora-ia" class="{{ request()->is('bitacora-ia*') ? 'activo' : '' }}">Bitácora de IA</a>
            @elseif ($u->esReclutador())
                <a href="/ofertas" class="{{ request()->is('ofertas*') || request()->is('postulaciones*') ? 'activo' : '' }}">Mis ofertas</a>
                <a href="/ofertas/create" class="{{ request()->is('ofertas/create') ? 'activo' : '' }}">Publicar oferta</a>
            @else
                <a href="/perfil" class="{{ request()->is('perfil*') ? 'activo' : '' }}">Mi perfil</a>
                <a href="/bolsa" class="{{ request()->is('bolsa*') ? 'activo' : '' }}">Bolsa de trabajo</a>
                <a href="/mis-postulaciones" class="{{ request()->is('mis-postulaciones') ? 'activo' : '' }}">Mis postulaciones</a>
            @endif
        </nav>

        <div class="usuario">
            <strong>{{ $u->nombreCompleto() }}</strong>
            {{ $u->correo }}<br>
            <span class="rol">{{ $u->rol->nombre_rol }}{{ $u->empresa ? ' · ' . $u->empresa->razon_social : '' }}</span>
            <form method="POST" action="/logout">
                @csrf
                <button type="submit">Cerrar sesión</button>
            </form>
        </div>
    </aside>

    <main class="contenido">
        @include('partials.mensajes')
        @yield('contenido')
    </main>
</div>
</body>
</html>
