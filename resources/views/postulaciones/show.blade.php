@extends('layouts.app')
@section('titulo', 'Postulación')

@section('contenido')
@php $perfil = $postulacion->perfil; @endphp
<div class="cabecera">
    <div>
        <h1>{{ $perfil->usuario->nombreCompleto() }}</h1>
        <p>{{ $perfil->titular }} · postuló a <strong>{{ $postulacion->oferta->titulo }}</strong></p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        @if ($perfil->archivo_cv)
            <a href="/postulaciones/{{ $postulacion->id_postulacion }}/cv" class="boton">Descargar CV (PDF)</a>
        @else
            <span class="ayuda" style="align-self:center">El postulante no adjuntó CV.</span>
        @endif
        <a href="/ofertas/{{ $postulacion->id_oferta }}" class="boton claro">Volver al ranking</a>
    </div>
</div>

<div class="grid-3">
    <div>
        <div class="caja">
            <h2>Perfil</h2>
            <p><strong>Habilidades:</strong> {{ $perfil->habilidades }}</p>
            <p><strong>Objetivo:</strong> {{ $perfil->expectativa_laboral }}</p>
            <h2 style="margin-top:18px">Experiencia</h2>
            @foreach ($perfil->experiencias as $e)
                <p><strong>{{ $e->puesto }}</strong> · {{ $e->empresa }} ({{ substr($e->fecha_inicio, 0, 4) }}–{{ $e->fecha_fin ? substr($e->fecha_fin, 0, 4) : 'actual' }})<br><small>{{ $e->descripcion }}</small></p>
            @endforeach
            <h2 style="margin-top:18px">Formación</h2>
            @foreach ($perfil->formaciones as $f)
                <p>{{ $f->grado_obtenido }} · {{ $f->institucion }}</p>
            @endforeach
        </div>
    </div>
    <div>
        <div class="caja">
            <h2>Score actual</h2>
            @include('partials.score', ['valor' => $postulacion->score_matching])
            <p class="explicacion" style="margin-top:10px">{{ $postulacion->explicacion_ia }}</p>
        </div>
        <div class="caja">
            <h2>Evaluaciones registradas</h2>
            @forelse ($evaluaciones as $ev)
                <p style="margin:0 0 10px">
                    <span class="etiqueta {{ $ev->estado == 'ok' ? 'verde' : 'rojo' }}">{{ $ev->metodo }}</span>
                    <strong>{{ $ev->score ?? '-' }}</strong> · {{ $ev->tiempo_ms }} ms
                    <small>{{ $ev->modelo }} · {{ \Carbon\Carbon::parse($ev->fecha)->format('d/m/Y H:i') }}</small>
                </p>
            @empty
                <p class="ayuda">Sin evaluaciones todavía.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
