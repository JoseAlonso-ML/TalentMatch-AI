<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Postulacion extends Model
{
    const ESTADOS = ['Pendiente', 'En Revisión', 'Seleccionado', 'Descartado'];

    protected $table = 'postulaciones';
    protected $primaryKey = 'id_postulacion';
    public $timestamps = false;
    protected $fillable = ['id_oferta', 'id_perfil', 'estado', 'score_matching', 'metodo_ia', 'explicacion_ia'];

    public function oferta()
    {
        return $this->belongsTo(Oferta::class, 'id_oferta');
    }

    public function perfil()
    {
        return $this->belongsTo(Perfil::class, 'id_perfil');
    }
}
