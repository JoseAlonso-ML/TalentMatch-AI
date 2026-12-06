@if ($valor === null)
    <span class="etiqueta gris">Sin evaluar</span>
@else
    <div class="score {{ $valor >= 70 ? '' : ($valor >= 40 ? 'medio' : 'bajo') }}">
        <b>{{ number_format($valor, 1) }}</b> <small style="display:inline">/ 100</small>
        <div class="barra"><i style="width: {{ $valor }}%"></i></div>
    </div>
@endif
