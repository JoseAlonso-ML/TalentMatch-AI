@extends('layouts.app')
@section('titulo', $oferta->titulo)

@section('contenido')
<div class="cabecera">
    <div><h1>{{ $oferta->titulo }}</h1><p>{{ $oferta->empresa->razon_social }} · {{ $oferta->modalidad }} · {{ $oferta->area_departamento }}</p></div>
    <a href="/bolsa" class="boton claro">Volver</a>
</div>
<div class="caja">
    <p style="margin-top:0">{{ $oferta->descripcion }}</p>
    <h2>Requisitos</h2>
    <div class="chips" style="margin-bottom:18px">
        @foreach (preg_split('/\s*,\s*/', $oferta->requisitos_tecnicos) as $req)
            <span class="chip">{{ $req }}</span>
        @endforeach
    </div>
    @if ($yaPostulo)
        <span class="etiqueta verde">Ya postulaste a esta oferta</span>
    @else
        <form method="POST" action="/bolsa/{{ $oferta->id_oferta }}/postular">
            @csrf
            <button class="boton">Postular con mi perfil</button>
        </form>
    @endif
</div>
@endsection
