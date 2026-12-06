<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IaInteraccion extends Model
{
    protected $table = 'ia_interacciones';
    protected $primaryKey = 'id_interaccion';
    public $timestamps = false;
    protected $fillable = ['id_oferta', 'id_perfil', 'id_postulacion', 'metodo', 'modelo', 'parametros', 'entrada',
                           'salida', 'score', 'tiempo_ms', 'estado', 'mensaje_error', 'origen'];
    protected $casts = ['parametros' => 'array'];

    public function oferta()
    {
        return $this->belongsTo(Oferta::class, 'id_oferta');
    }
}
