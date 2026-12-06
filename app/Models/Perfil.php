<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perfil extends Model
{
    protected $table = 'perfiles';
    protected $primaryKey = 'id_perfil';
    public $timestamps = false;
    protected $fillable = ['id_usuario', 'titular', 'habilidades', 'expectativa_laboral', 'archivo_cv'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    public function experiencias()
    {
        return $this->hasMany(Experiencia::class, 'id_perfil')->orderByDesc('fecha_inicio');
    }

    public function formaciones()
    {
        return $this->hasMany(Formacion::class, 'id_perfil')->orderByDesc('fecha_inicio');
    }

    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class, 'id_perfil');
    }

    // Texto que se envia a la IA. NO incluye nombre, correo ni datos personales
    // (solo informacion profesional), asi se protege la privacidad.
    public function textoParaIA()
    {
        $texto = "Titular: {$this->titular}\n";
        $texto .= "Habilidades: {$this->habilidades}\n";
        $texto .= "Objetivo profesional: {$this->expectativa_laboral}\n";

        foreach ($this->experiencias as $e) {
            $hasta = $e->fecha_fin ? substr($e->fecha_fin, 0, 4) : 'actualidad';
            $texto .= "Experiencia: {$e->puesto} (" . substr($e->fecha_inicio, 0, 4) . "-$hasta). {$e->descripcion}\n";
        }

        foreach ($this->formaciones as $f) {
            $texto .= "Formacion: {$f->grado_obtenido}\n";
        }

        return trim($texto);
    }
}
