@extends('layouts.app')
@section('titulo', 'Bolsa de trabajo')

@section('contenido')
<div class="cabecera"><div><h1>Bolsa de trabajo</h1><p>{{ $ofertas->count() }} ofertas activas</p></div></div>

<form class="filtros" method="GET">
    <input name="buscar" value="{{ $buscar }}" placeholder="Puesto o tecnología (ej. Laravel)">
    <select name="modalidad">
        <option value="">Cualquier modalidad</option>
        @foreach (['Presencial', 'Remoto', 'Híbrido'] as $m)
            <option {{ request('modalidad') == $m ? 'selected' : '' }}>{{ $m }}</option>
        @endforeach
    </select>
    <button class="boton claro">Filtrar</button>
</form>

<div class="ofertas">
    @forelse ($ofertas as $o)
        <article class="oferta">
            <h3>{{ $o->titulo }}</h3>
            <div class="empresa">{{ $o->empresa->razon_social }} · {{ $o->modalidad }}</div>
            <div class="requisitos">{{ $o->requisitos_tecnicos }}</div>
            <div class="pie">
                @if (in_array($o->id_oferta, $postuladas))
                    <span class="etiqueta verde">Ya postulaste</span>
                @else
                    <span></span>
                @endif
                <a href="/bolsa/{{ $o->id_oferta }}" class="boton chico">Ver oferta</a>
            </div>
        </article>
    @empty
        <p class="vacio">No hay ofertas con esos filtros.</p>
    @endforelse
</div>
@endsection
