@extends('layouts.app')
@section('titulo', 'Panel')

@section('contenido')
@php $u = auth()->user(); @endphp
<div class="cabecera">
    <div>
        <h1>Hola, {{ explode(' ', $u->nombres)[0] }}</h1>
        <p>Panel de {{ strtolower($u->rol->nombre_rol) }}</p>
    </div>
</div>

@if ($u->esAdmin())
    <div class="numeros">
        <div class="numero"><b>{{ $empresas }}</b><span>Empresas</span></div>
        <div class="numero"><b>{{ $usuarios }}</b><span>Usuarios</span></div>
        <div class="numero"><b>{{ $ofertas }}</b><span>Ofertas</span></div>
        <div class="numero"><b>{{ $interacciones }}</b><span>Interacciones con IA registradas</span></div>
    </div>
    <div class="caja">
        <h2>Últimas evaluaciones de matching</h2>
        <div class="tabla">
            <table>
                <tr><th>#</th><th>Fecha</th><th>Método</th><th>Modelo</th><th>Oferta</th><th>Score</th><th>Tiempo</th><th>Estado</th></tr>
                @forelse ($ultimas as $i)
                    <tr>
                        <td><a href="/bitacora-ia/{{ $i->id_interaccion }}">{{ $i->id_interaccion }}</a></td>
                        <td>{{ \Carbon\Carbon::parse($i->fecha)->format('d/m H:i') }}</td>
                        <td>{{ $i->metodo }}</td>
                        <td>{{ $i->modelo }}</td>
                        <td>{{ $i->oferta->titulo ?? '-' }}</td>
                        <td>{{ $i->score ?? '-' }}</td>
                        <td>{{ $i->tiempo_ms }} ms</td>
                        <td><span class="etiqueta {{ $i->estado == 'ok' ? 'verde' : 'rojo' }}">{{ $i->estado }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="vacio">Todavía no se ejecutó ningún matching.</td></tr>
                @endforelse
            </table>
        </div>
    </div>

@elseif ($u->esReclutador())
    <div class="numeros">
        <div class="numero"><b>{{ $activas }}</b><span>Ofertas activas</span></div>
        <div class="numero"><b>{{ $postulaciones }}</b><span>Postulaciones recibidas</span></div>
        <div class="numero"><b>{{ $sinScore }}</b><span>Postulaciones sin evaluar</span></div>
    </div>
    <div class="caja">
        <div class="cabecera" style="margin-bottom:10px"><h2 style="margin:0">Ofertas de {{ $u->empresa->razon_social }}</h2><a href="/ofertas/create" class="boton">Publicar oferta</a></div>
        <div class="tabla">
            <table>
                <tr><th>Oferta</th><th>Modalidad</th><th>Postulantes</th><th>Estado</th><th></th></tr>
                @forelse ($ofertas as $o)
                    <tr>
                        <td><strong>{{ $o->titulo }}</strong><small>{{ $o->area_departamento }}</small></td>
                        <td>{{ $o->modalidad }}</td>
                        <td>{{ $o->postulaciones_count }}</td>
                        <td>@include('partials.estado', ['estado' => $o->estado])</td>
                        <td><a href="/ofertas/{{ $o->id_oferta }}" class="boton chico claro">Ver ranking</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="vacio">Aún no publicas ofertas.</td></tr>
                @endforelse
            </table>
        </div>
    </div>

@else
    @if (!$perfil || empty($perfil->habilidades))
        <div class="alerta aviso">Completa tus <strong>habilidades</strong> en <a href="/perfil">Mi perfil</a>: la IA las usa para compararte con las ofertas.</div>
    @endif
    <div class="numeros">
        <div class="numero"><b>{{ $ofertasActivas }}</b><span>Ofertas activas</span></div>
        <div class="numero"><b>{{ $postulaciones->count() }}</b><span>Mis postulaciones</span></div>
        <div class="numero"><b>{{ $postulaciones->where('estado', 'Seleccionado')->count() }}</b><span>Seleccionado</span></div>
    </div>
    <div class="caja">
        <div class="cabecera" style="margin-bottom:10px"><h2 style="margin:0">Mis postulaciones</h2><a href="/bolsa" class="boton">Ver ofertas</a></div>
        <div class="tabla">
            <table>
                <tr><th>Oferta</th><th>Empresa</th><th>Fecha</th><th>Estado</th></tr>
                @forelse ($postulaciones as $p)
                    <tr>
                        <td>{{ $p->oferta->titulo }}</td>
                        <td>{{ $p->oferta->empresa->razon_social }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->fecha_postulacion)->format('d/m/Y') }}</td>
                        <td>@include('partials.estado', ['estado' => $p->estado])</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="vacio">Todavía no postulas a ninguna oferta.</td></tr>
                @endforelse
            </table>
        </div>
    </div>
@endif
@endsection
