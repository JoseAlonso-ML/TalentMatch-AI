<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Acceso denegado</title><link rel="stylesheet" href="{{ asset('css/app.css') }}"></head>
<body>
<div class="acceso-form" style="min-height:100vh">
    <div class="caja" style="max-width:440px;text-align:center">
        <h2>403 · Acceso denegado</h2>
        <p class="ayuda">{{ $exception->getMessage() ?: 'No tienes permiso para ver esta página.' }}</p>
        <a href="/panel" class="boton" style="margin-top:10px">Volver al panel</a>
    </div>
</div>
</body>
</html>
