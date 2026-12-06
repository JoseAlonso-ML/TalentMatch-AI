<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formacion extends Model
{
    protected $table = 'formacion_academica';
    protected $primaryKey = 'id_formacion';
    public $timestamps = false;
    protected $fillable = ['id_perfil', 'institucion', 'grado_obtenido', 'fecha_inicio', 'fecha_fin'];

    public function perfil()
    {
        return $this->belongsTo(Perfil::class, 'id_perfil');
    }
}
