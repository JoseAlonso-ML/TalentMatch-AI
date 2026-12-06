@extends('layouts.app')
@section('titulo', 'Empresas')

@section('contenido')
<div class="cabecera">
    <div><h1>Empresas</h1><p>Organizaciones que publican ofertas en la plataforma.</p></div>
    <a href="/empresas/create" class="boton">Registrar empresa</a>
</div>

<div class="caja">
    <form class="filtros" method="GET">
        <input name="buscar" value="{{ $buscar }}" placeholder="Buscar por razón social o RUC">
        <button class="boton claro">Buscar</button>
    </form>
    <div class="tabla">
        <table>
            <tr><th>Razón social</th><th>RUC</th><th>Sector</th><th>Reclutadores</th><th>Ofertas</th><th></th></tr>
            @forelse ($empresas as $e)
                <tr>
                    <td><strong>{{ $e->razon_social }}</strong></td>
                    <td>{{ $e->ruc }}</td>
                    <td>{{ $e->sector }}</td>
                    <td>{{ $e->reclutadores_count }}</td>
                    <td>{{ $e->ofertas_count }}</td>
                    <td>
                        <div class="acciones">
                            <a href="/empresas/{{ $e->id_empresa }}/edit" class="boton chico claro">Editar</a>
                            <form method="POST" action="/empresas/{{ $e->id_empresa }}" onsubmit="return confirm('¿Eliminar {{ $e->razon_social }}?')">
                                @csrf @method('DELETE')
                                <button class="boton chico peligro">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="vacio">No hay empresas.</td></tr>
            @endforelse
        </table>
    </div>
    <div class="paginacion">{{ $empresas->links() }}</div>
</div>
@endsection
