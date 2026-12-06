@extends('layouts.app')
@section('titulo', $oferta->titulo)

@section('contenido')
<div class="cabecera">
    <div>
        <h1>{{ $oferta->titulo }}</h1>
        <p>{{ $oferta->area_departamento }} · {{ $oferta->modalidad }} · @include('partials.estado', ['estado' => $oferta->estado])</p>
    </div>
    <div class="acciones">
        <a href="/ofertas/{{ $oferta->id_oferta }}/edit" class="boton claro">Editar oferta</a>
        <a href="/ofertas" class="boton claro">Volver</a>
    </div>
</div>

<div class="caja">
    <p style="margin-top:0">{{ $oferta->descripcion }}</p>
    <div class="chips">
        @foreach (preg_split('/\s*,\s*/', $oferta->requisitos_tecnicos) as $req)
            <span class="chip">{{ $req }}</span>
        @endforeach
    </div>
</div>

<div class="panel-ia">
    <div>
        <h2>Matching con IA</h2>
        <p>Ordena a los {{ $postulaciones->count() }} postulantes según su compatibilidad con la oferta. Cada evaluación queda registrada en la bitácora.</p>
        @if (!$iaConfigurada)
            <p style="color:#F5C26B;margin-top:6px">Sin GEMINI_API_KEY en el .env: solo funciona la línea base.</p>
        @endif
    </div>
    <form method="POST" action="/ofertas/{{ $oferta->id_oferta }}/matching">
        @csrf
        <div>
            <label for="metodo">Método</label>
            <select name="metodo" id="metodo">
                @foreach ($metodos as $clave => $nombre)
                    <option value="{{ $clave }}" {{ $clave == 'llm' && $iaConfigurada ? 'selected' : '' }}>{{ $nombre }}</option>
                @endforeach
            </select>
        </div>
        <button class="boton" onclick="this.textContent='Evaluando...'">Calcular ranking</button>
    </form>
</div>

<div class="caja">
    <h2>Ranking de postulantes</h2>
    <div class="tabla">
        <table>
            <tr><th>#</th><th>Postulante</th><th>Score</th><th>Explicación</th><th>Estado</th><th></th></tr>
            @forelse ($postulaciones as $i => $p)
                <tr>
                    <td class="posicion">{{ $p->score_matching !== null ? $i + 1 : '–' }}</td>
                    <td>
                        <strong>{{ $p->perfil->usuario->nombreCompleto() }}</strong>
                        <small>{{ $p->perfil->titular }}</small>
                    </td>
                    <td>
                        @include('partials.score', ['valor' => $p->score_matching])
                        @if ($p->metodo_ia)<small>{{ $p->metodo_ia }}</small>@endif
                    </td>
                    <td class="explicacion">{{ \Illuminate\Support\Str::limit($p->explicacion_ia, 220) }}</td>
                    <td>
                        <form method="POST" action="/postulaciones/{{ $p->id_postulacion }}/estado">
                            @csrf @method('PATCH')
                            <select name="estado" onchange="this.form.submit()" style="min-width:130px">
                                @foreach (\App\Models\Postulacion::ESTADOS as $e)
                                    <option {{ $p->estado == $e ? 'selected' : '' }}>{{ $e }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td><a href="/postulaciones/{{ $p->id_postulacion }}" class="boton chico claro">Detalle</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="vacio">Esta oferta todavía no tiene postulaciones.</td></tr>
            @endforelse
        </table>
    </div>
</div>
@endsection
