@extends('layouts.app')
@section('titulo', 'Mis postulaciones')

@section('contenido')
<div class="cabecera"><div><h1>Mis postulaciones</h1></div><a href="/bolsa" class="boton">Ver ofertas</a></div>
<div class="caja">
    <div class="tabla">
        <table>
            <tr><th>Oferta</th><th>Empresa</th><th>Fecha</th><th>Estado</th><th></th></tr>
            @forelse ($postulaciones as $p)
                <tr>
                    <td><strong>{{ $p->oferta->titulo }}</strong></td>
                    <td>{{ $p->oferta->empresa->razon_social }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->fecha_postulacion)->format('d/m/Y') }}</td>
                    <td>@include('partials.estado', ['estado' => $p->estado])</td>
                    <td>
                        @if ($p->estado == 'Pendiente')
                            <form method="POST" action="/mis-postulaciones/{{ $p->id_postulacion }}" onsubmit="return confirm('¿Retirar la postulación?')">
                                @csrf @method('DELETE')
                                <button class="boton chico peligro">Retirar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="vacio">Aún no postulas. <a href="/bolsa">Revisa las ofertas</a>.</td></tr>
            @endforelse
        </table>
    </div>
</div>
@endsection
