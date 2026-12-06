@if (session('ok'))
    <div class="alerta ok">{{ session('ok') }}</div>
@endif
@if (session('error'))
    <div class="alerta error">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="alerta error">
        <ul>
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif
