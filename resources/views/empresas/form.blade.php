@extends('layouts.app')
@section('titulo', $empresa->exists ? 'Editar empresa' : 'Registrar empresa')

@section('contenido')
<div class="cabecera"><div><h1>{{ $empresa->exists ? 'Editar empresa' : 'Registrar empresa' }}</h1></div></div>

<div class="caja">
    <form method="POST" action="{{ $empresa->exists ? '/empresas/' . $empresa->id_empresa : '/empresas' }}" class="form">
        @csrf
        @if ($empresa->exists) @method('PUT') @endif
        <div class="completo">
            <label>Razón social</label>
            <input name="razon_social" value="{{ old('razon_social', $empresa->razon_social) }}" maxlength="150" required>
        </div>
        <div>
            <label>RUC <small>(11 dígitos)</small></label>
            <input name="ruc" value="{{ old('ruc', $empresa->ruc) }}" maxlength="11" inputmode="numeric" required>
            @error('ruc')<div class="error-campo">{{ $message }}</div>@enderror
        </div>
        <div>
            <label>Sector</label>
            <input name="sector" value="{{ old('sector', $empresa->sector) }}" maxlength="100">
        </div>
        <div class="completo">
            <label>Descripción</label>
            <textarea name="descripcion" maxlength="1000">{{ old('descripcion', $empresa->descripcion) }}</textarea>
        </div>
        <div class="completo acciones">
            <button class="boton">Guardar</button>
            <a href="/empresas" class="boton claro">Cancelar</a>
        </div>
    </form>
</div>
@endsection
