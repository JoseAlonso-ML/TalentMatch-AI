@extends('layouts.app')
@section('titulo', $oferta->exists ? 'Editar oferta' : 'Publicar oferta')

@section('contenido')
<div class="cabecera"><div><h1>{{ $oferta->exists ? 'Editar oferta' : 'Publicar oferta' }}</h1></div></div>

<div class="caja">
    <form method="POST" action="{{ $oferta->exists ? '/ofertas/' . $oferta->id_oferta : '/ofertas' }}" class="form">
        @csrf
        @if ($oferta->exists) @method('PUT') @endif
        <div><label>Título del puesto</label><input name="titulo" value="{{ old('titulo', $oferta->titulo) }}" maxlength="150" required></div>
        <div><label>Área o departamento</label><input name="area_departamento" value="{{ old('area_departamento', $oferta->area_departamento) }}" maxlength="100"></div>
        <div class="completo">
            <label>Descripción</label>
            <textarea name="descripcion" required>{{ old('descripcion', $oferta->descripcion) }}</textarea>
            @error('descripcion')<div class="error-campo">{{ $message }}</div>@enderror
        </div>
        <div class="completo">
            <label>Requisitos técnicos <small>(separados por comas)</small></label>
            <textarea name="requisitos_tecnicos" style="min-height:70px" required>{{ old('requisitos_tecnicos', $oferta->requisitos_tecnicos) }}</textarea>
            <div class="ayuda">La línea base compara estos términos literalmente; la IA también reconoce sinónimos.</div>
        </div>
        <div>
            <label>Modalidad</label>
            <select name="modalidad">
                @foreach (['Presencial', 'Remoto', 'Híbrido'] as $m)
                    <option {{ old('modalidad', $oferta->modalidad) == $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Estado</label>
            <select name="estado">
                @foreach (['Activa', 'Cerrada'] as $e)
                    <option {{ old('estado', $oferta->estado) == $e ? 'selected' : '' }}>{{ $e }}</option>
                @endforeach
            </select>
        </div>
        <div class="completo acciones">
            <button class="boton">Guardar</button>
            <a href="/ofertas" class="boton claro">Cancelar</a>
        </div>
    </form>
</div>
@endsection
