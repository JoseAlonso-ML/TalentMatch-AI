<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - TalentMatch AI</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="acceso">
    <section class="acceso-arte">
        <div class="marca" style="padding:0">Talent<span style="color:#6FD3C9">Match</span> AI</div>
        <div>
            <h1>El candidato correcto, aunque no use las mismas palabras.</h1>
            <p>Plataforma de reclutamiento que ordena a los postulantes según su compatibilidad con la oferta usando IA semántica.</p>
        </div>
        <div class="match-demo" aria-hidden="true">
            <div>Servicios web RESTful con Laravel <b>APIs REST · PHP</b></div>
            <div>Pipelines de integración continua <b>CI/CD</b></div>
            <div>Amazon Web Services EC2 <b>AWS</b></div>
        </div>
    </section>

    <section class="acceso-form">
        <div class="caja">
            <h2>Iniciar sesión</h2>
            <p class="ayuda" style="margin-bottom:18px">Ingresa con tu correo registrado.</p>
            @include('partials.mensajes')
            <form method="POST" action="/login" class="form">
                @csrf
                <div>
                    <label for="correo">Correo</label>
                    <input type="email" id="correo" name="correo" value="{{ old('correo') }}" autocomplete="username" required>
                </div>
                <div>
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" required>
                </div>
                <label style="display:flex;gap:8px;align-items:center;font-weight:400"><input type="checkbox" name="recordar" value="1"> Recordarme</label>
                <button type="submit" class="boton">Ingresar</button>
            </form>
            <p class="ayuda" style="margin-top:16px">¿Buscas trabajo? <a href="/registro">Crea tu cuenta de postulante</a></p>
        </div>
    </section>
</div>
</body>
</html>
