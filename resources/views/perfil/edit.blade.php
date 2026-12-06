@extends('layouts.app')
@section('titulo', 'Mi perfil')

@section('contenido')
<div class="cabecera"><div><h1>Mi perfil profesional</h1><p>Esta información se usa para compararte con las ofertas. Tu nombre y correo no se envían a la IA.</p></div></div>

<div class="caja">
    <form method="POST" action="/perfil" enctype="multipart/form-data" class="form">
        @csrf @method('PUT')
        <div class="completo"><label>Titular</label><input name="titular" value="{{ old('titular', $perfil->titular) }}" required></div>
        <div class="completo">
            <label>Habilidades <small>(separadas por comas)</small></label>
            <textarea name="habilidades" required>{{ old('habilidades', $perfil->habilidades) }}</textarea>
            @error('habilidades')<div class="error-campo">{{ $message }}</div>@enderror
        </div>
        <div class="completo"><label>Objetivo / expectativa laboral</label><textarea name="expectativa_laboral" style="min-height:60px">{{ old('expectativa_laboral', $perfil->expectativa_laboral) }}</textarea></div>
        <div>
            <label>CV en PDF <small>(máx. 3 MB)</small></label>
            <input type="file" name="cv" accept="application/pdf">
            @if ($perfil->archivo_cv)<div class="ayuda">Ya tienes un CV cargado · <a href="/perfil/cv">descargar</a></div>@endif
        </div>
        <div class="completo acciones"><button class="boton">Guardar perfil</button></div>
    </form>
</div>

<div class="grid-2">
    <div class="caja" id="experiencia">
        <h2>Experiencia laboral</h2>
        @foreach ($perfil->experiencias as $e)
            <div style="display:flex;justify-content:space-between;gap:10px;border-bottom:1px solid var(--linea);padding:8px 0">
                <div><strong>{{ $e->puesto }}</strong> · {{ $e->empresa }}<small style="display:block;color:var(--gris)">{{ $e->fecha_inicio }} – {{ $e->fecha_fin ?? 'actual' }}</small></div>
                <form method="POST" action="/perfil/experiencias/{{ $e->id_experiencia }}">@csrf @method('DELETE')<button class="boton chico peligro">Quitar</button></form>
            </div>
        @endforeach
        <form method="POST" action="/perfil/experiencias" class="form" style="margin-top:14px">
            @csrf
            <div><label>Empresa</label><input name="empresa" required></div>
            <div><label>Puesto</label><input name="puesto" required></div>
            <div class="completo"><label>Descripción</label><textarea name="descripcion" style="min-height:60px"></textarea></div>
            <div><label>Inicio</label><input type="date" name="fecha_inicio" required></div>
            <div><label>Fin <small>(vacío = actual)</small></label><input type="date" name="fecha_fin"></div>
            <div class="completo"><button class="boton claro">Agregar experiencia</button></div>
        </form>
    </div>

    <div class="caja" id="formacion">
        <h2>Formación académica</h2>
        @foreach ($perfil->formaciones as $f)
            <div style="display:flex;justify-content:space-between;gap:10px;border-bottom:1px solid var(--linea);padding:8px 0">
                <div><strong>{{ $f->grado_obtenido }}</strong><small style="display:block;color:var(--gris)">{{ $f->institucion }}</small></div>
                <form method="POST" action="/perfil/formaciones/{{ $f->id_formacion }}">@csrf @method('DELETE')<button class="boton chico peligro">Quitar</button></form>
            </div>
        @endforeach
        <form method="POST" action="/perfil/formaciones" class="form" style="margin-top:14px">
            @csrf
            <div class="completo"><label>Institución</label><input name="institucion" required></div>
            <div class="completo"><label>Grado obtenido</label><input name="grado_obtenido" required></div>
            <div><label>Inicio</label><input type="date" name="fecha_inicio" required></div>
            <div><label>Fin</label><input type="date" name="fecha_fin"></div>
            <div class="completo"><button class="boton claro">Agregar formación</button></div>
        </form>
    </div>
</div>
@endsection
