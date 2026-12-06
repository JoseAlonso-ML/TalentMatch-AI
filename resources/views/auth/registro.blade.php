<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta - TalentMatch AI</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="acceso" style="grid-template-columns: 1fr">
    <section class="acceso-form">
        <div class="caja" style="max-width:520px">
            <h2>Crear cuenta de postulante</h2>
            <p class="ayuda" style="margin-bottom:18px">Las empresas y reclutadores son registrados por el administrador.</p>
            @include('partials.mensajes')
            <form method="POST" action="/registro" class="form" style="grid-template-columns:1fr 1fr">
                @csrf
                <div><label>Nombres</label><input name="nombres" value="{{ old('nombres') }}" required></div>
                <div><label>Apellidos</label><input name="apellidos" value="{{ old('apellidos') }}" required></div>
                <div class="completo"><label>Correo</label><input type="email" name="correo" value="{{ old('correo') }}" required></div>
                <div class="completo"><label>Titular profesional <small>(ej. Desarrollador Backend)</small></label><input name="titular" value="{{ old('titular') }}" required></div>
                <div><label>Contraseña <small>(mín. 8)</small></label><input type="password" name="password" required></div>
                <div><label>Repetir contraseña</label><input type="password" name="password_confirmation" required></div>
                <div class="completo acciones">
                    <button type="submit" class="boton">Crear cuenta</button>
                    <a href="/login" class="boton claro">Ya tengo cuenta</a>
                </div>
            </form>
        </div>
    </section>
</div>
</body>
</html>
