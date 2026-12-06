@php
    $color = ['Pendiente' => 'gris', 'En Revisión' => 'azul', 'Seleccionado' => 'verde', 'Descartado' => 'rojo',
              'Activa' => 'verde', 'Cerrada' => 'gris'][$estado] ?? 'gris';
@endphp
<span class="etiqueta {{ $color }}">{{ $estado }}</span>
