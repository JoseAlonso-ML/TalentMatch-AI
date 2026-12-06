<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BitacoraIaController;
use App\Http\Controllers\BolsaTrabajoController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\OfertaController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\PostulacionController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/panel');
});

// ---------- Autenticacion (solo invitados) ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1'); // max 6 intentos por minuto
    Route::get('/registro', [AuthController::class, 'formRegistro']);
    Route::post('/registro', [AuthController::class, 'registro']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/panel', [PanelController::class, 'index']);

    // ---------- Administrador ----------
    Route::middleware('rol:Administrador')->group(function () {
        Route::resource('empresas', EmpresaController::class)->except('show');
        Route::resource('usuarios', UsuarioController::class)->except('show');
        Route::get('/bitacora-ia', [BitacoraIaController::class, 'index']);
        Route::get('/bitacora-ia/{id}', [BitacoraIaController::class, 'show']);
    });

    // ---------- Reclutador ----------
    Route::middleware('rol:Reclutador')->group(function () {
        Route::resource('ofertas', OfertaController::class);
        Route::post('/ofertas/{oferta}/matching', [PostulacionController::class, 'matching']);
        Route::patch('/postulaciones/{postulacion}/estado', [PostulacionController::class, 'cambiarEstado']);
        Route::get('/postulaciones/{postulacion}/cv', [PostulacionController::class, 'descargarCv']);
        Route::get('/postulaciones/{postulacion}', [PostulacionController::class, 'show']);
    });

    // ---------- Postulante ----------
    Route::middleware('rol:Postulante')->group(function () {
        Route::get('/perfil', [PerfilController::class, 'edit']);
        Route::put('/perfil', [PerfilController::class, 'update']);
        Route::get('/perfil/cv', [PerfilController::class, 'descargarCv']);
        Route::post('/perfil/experiencias', [PerfilController::class, 'guardarExperiencia']);
        Route::delete('/perfil/experiencias/{id}', [PerfilController::class, 'eliminarExperiencia']);
        Route::post('/perfil/formaciones', [PerfilController::class, 'guardarFormacion']);
        Route::delete('/perfil/formaciones/{id}', [PerfilController::class, 'eliminarFormacion']);

        Route::get('/bolsa', [BolsaTrabajoController::class, 'index']);
        Route::get('/bolsa/{oferta}', [BolsaTrabajoController::class, 'show']);
        Route::post('/bolsa/{oferta}/postular', [BolsaTrabajoController::class, 'postular']);
        Route::get('/mis-postulaciones', [BolsaTrabajoController::class, 'misPostulaciones']);
        Route::delete('/mis-postulaciones/{postulacion}', [BolsaTrabajoController::class, 'retirar']);
    });
});
