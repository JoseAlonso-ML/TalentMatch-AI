@extends('layouts.app')
@section('titulo', 'Mis ofertas')

@section('contenido')
<div class="cabecera">
    <div><h1>Ofertas de {{ auth()->user()->empresa->razon_social }}</h1><p>Publica vacantes y revisa el ranking de postulantes.</p></div>
    <a href="/ofertas/create" class="boton">Publicar oferta</a>
</div>

<div class="caja">
    <form class="filtros" method="GET">
        <select name="estado" onchange="this.form.submit()">
            <option value="">Todas</option>
            <option value="Activa" {{ request('estado') == 'Activa' ? 'selected' : '' }}>Activas</option>
            <option value="Cerrada" {{ request('estado') == 'Cerrada' ? 'selected' : '' }}>Cerradas</option>
        </select>
    </form>
    <div class="tabla">
        <table>
            <tr><th>Oferta</th><th>Requisitos</th><th>Modalidad</th><th>Postulantes</th><th>Estado</th><th></th></tr>
            @forelse ($ofertas as $o)
                <tr>
                    <td><strong>{{ $o->titulo }}</strong><small>{{ $o->area_departamento }}</small></td>
                    <td style="max-width:300px"><small>{{ $o->requisitos_tecnicos }}</small></td>
                    <td>{{ $o->modalidad }}</td>
                    <td>{{ $o->postulaciones_count }}</td>
                    <td>@include('partials.estado', ['estado' => $o->estado])</td>
                    <td>
                        <div class="acciones">
                            <a href="/ofertas/{{ $o->id_oferta }}" class="boton chico">Ranking</a>
                            <a href="/ofertas/{{ $o->id_oferta }}/edit" class="boton chico claro">Editar</a>
                            <form method="POST" action="/ofertas/{{ $o->id_oferta }}" onsubmit="return confirm('¿Eliminar la oferta? Si tiene postulantes se cerrará.')">
                                @csrf @method('DELETE')
                                <button class="boton chico peligro">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="vacio">No hay ofertas.</td></tr>
            @endforelse
        </table>
    </div>
</div>
@endsection
