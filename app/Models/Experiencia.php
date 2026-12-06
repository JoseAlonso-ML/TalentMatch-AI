<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experiencia extends Model
{
    protected $table = 'experiencia_laboral';
    protected $primaryKey = 'id_experiencia';
    public $timestamps = false;
    protected $fillable = ['id_perfil', 'empresa', 'puesto', 'descripcion', 'fecha_inicio', 'fecha_fin'];

    public function perfil()
    {
        return $this->belongsTo(Perfil::class, 'id_perfil');
    }
}
