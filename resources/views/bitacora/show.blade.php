@extends('layouts.app')
@section('titulo', 'Interacción ' . $i->id_interaccion)

@section('contenido')
<div class="cabecera">
    <div><h1>Interacción #{{ $i->id_interaccion }}</h1><p>{{ $i->metodo }} · {{ $i->modelo }} · {{ $i->tiempo_ms }} ms · {{ $i->fecha }}</p></div>
    <a href="/bitacora-ia" class="boton claro">Volver</a>
</div>
@if ($i->estado == 'error')
    <div class="alerta error">{{ $i->mensaje_error }}</div>
@endif
<div class="grid-2">
    <div class="caja"><h2>Entrada (anonimizada)</h2><pre class="codigo">{{ $i->entrada }}</pre></div>
    <div class="caja">
        <h2>Salida · score {{ $i->score ?? '-' }}</h2>
        <pre class="codigo">{{ $i->salida }}</pre>
        <h2 style="margin-top:14px">Parámetros</h2>
        <pre class="codigo">{{ json_encode($i->parametros, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
    </div>
</div>
@endsection
