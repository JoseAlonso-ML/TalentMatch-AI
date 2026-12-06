@extends('layouts.app')
@section('titulo', 'Bitácora de IA')

@section('contenido')
<div class="cabecera"><div><h1>Bitácora de IA</h1><p>Cada evaluación guarda entrada anonimizada, salida, modelo, parámetros y tiempo. No se guardan claves API.</p></div></div>

<div class="caja">
    <h2>Resumen por método</h2>
    <div class="tabla">
        <table>
            <tr><th>Método</th><th>Modelo</th><th>Evaluaciones</th><th>Tiempo promedio</th><th>Score promedio</th><th>Errores</th></tr>
            @forelse ($resumen as $r)
                <tr><td>{{ $r->metodo }}</td><td>{{ $r->modelo }}</td><td>{{ $r->total }}</td><td>{{ $r->tiempo_promedio }} ms</td><td>{{ $r->score_promedio ?? '-' }}</td><td>{{ $r->errores }}</td></tr>
            @empty
                <tr><td colspan="6" class="vacio">Sin registros.</td></tr>
            @endforelse
        </table>
    </div>
</div>

@php
    $maxScore = max(1, (float) ($grafico->max('score_promedio') ?? 0));
    $maxTiempo = max(1, (float) ($grafico->max('tiempo_promedio') ?? 0));
    $alto = 24 + max(1, $grafico->count()) * 46;
@endphp

<div class="caja">
    <h2>Gráfico comparativo por método (datos reales)</h2>
    <p class="ayuda" style="margin-top:-6px">Calculado en vivo desde <code>ia_interacciones</code>, agrupado por método. Barras relativas al máximo registrado.</p>

    @if ($grafico->isEmpty())
        <p class="vacio">Sin registros para graficar.</p>
    @else
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;margin-top:12px">
            {{-- Score promedio --}}
            <div>
                <h3 style="margin:0 0 8px;font-size:15px;color:#0f172a">Score promedio</h3>
                <svg viewBox="0 0 640 {{ $alto }}" width="100%" role="img" aria-label="Score promedio por método">
                    @foreach ($grafico as $idx => $g)
                        @php
                            $y = 8 + $idx * 46;
                            $w = max(2, ((float) $g->score_promedio / $maxScore) * 420);
                        @endphp
                        <text x="0" y="{{ $y + 20 }}" font-size="13" fill="#334155">{{ $g->metodo }}</text>
                        <rect x="150" y="{{ $y }}" width="420" height="26" rx="5" fill="#e2e8f0"/>
                        <rect x="150" y="{{ $y }}" width="{{ $w }}" height="26" rx="5" fill="#2563eb"/>
                        <text x="{{ 150 + $w + 8 }}" y="{{ $y + 18 }}" font-size="12" fill="#0f172a">{{ number_format((float) $g->score_promedio, 2) }}</text>
                    @endforeach
                </svg>
            </div>

            {{-- Tiempo promedio --}}
            <div>
                <h3 style="margin:0 0 8px;font-size:15px;color:#0f172a">Tiempo promedio (ms)</h3>
                <svg viewBox="0 0 640 {{ $alto }}" width="100%" role="img" aria-label="Tiempo promedio en milisegundos por método">
                    @foreach ($grafico as $idx => $g)
                        @php
                            $y = 8 + $idx * 46;
                            $w = max(2, ((float) $g->tiempo_promedio / $maxTiempo) * 420);
                        @endphp
                        <text x="0" y="{{ $y + 20 }}" font-size="13" fill="#334155">{{ $g->metodo }}</text>
                        <rect x="150" y="{{ $y }}" width="420" height="26" rx="5" fill="#e2e8f0"/>
                        <rect x="150" y="{{ $y }}" width="{{ $w }}" height="26" rx="5" fill="#059669"/>
                        <text x="{{ 150 + $w + 8 }}" y="{{ $y + 18 }}" font-size="12" fill="#0f172a">{{ number_format((float) $g->tiempo_promedio) }} ms</text>
                    @endforeach
                </svg>
            </div>
        </div>
    @endif
</div>

<div class="caja">
    <form class="filtros" method="GET">
        <select name="metodo">
            <option value="">Todos los métodos</option>
            @foreach (array_keys(\App\Services\Matching\ServicioMatching::METODOS) as $m)
                <option {{ request('metodo') == $m ? 'selected' : '' }}>{{ $m }}</option>
            @endforeach
        </select>
        <select name="estado">
            <option value="">Todos los estados</option>
            <option {{ request('estado') == 'ok' ? 'selected' : '' }}>ok</option>
            <option {{ request('estado') == 'error' ? 'selected' : '' }}>error</option>
        </select>
        <button class="boton claro">Filtrar</button>
    </form>
    <div class="tabla">
        <table>
            <tr><th>#</th><th>Fecha</th><th>Origen</th><th>Método</th><th>Modelo</th><th>Oferta</th><th>Perfil</th><th>Score</th><th>Tiempo</th><th>Estado</th></tr>
            @foreach ($interacciones as $i)
                <tr>
                    <td><a href="/bitacora-ia/{{ $i->id_interaccion }}">{{ $i->id_interaccion }}</a></td>
                    <td>{{ \Carbon\Carbon::parse($i->fecha)->format('d/m H:i:s') }}</td>
                    <td>{{ $i->origen }}</td>
                    <td>{{ $i->metodo }}</td>
                    <td>{{ $i->modelo }}</td>
                    <td>{{ $i->id_oferta }}</td>
                    <td>{{ $i->id_perfil }}</td>
                    <td>{{ $i->score ?? '-' }}</td>
                    <td>{{ $i->tiempo_ms }} ms</td>
                    <td><span class="etiqueta {{ $i->estado == 'ok' ? 'verde' : 'rojo' }}">{{ $i->estado }}</span></td>
                </tr>
            @endforeach
        </table>
    </div>
    <div class="paginacion">{{ $interacciones->links() }}</div>
</div>
@endsection
