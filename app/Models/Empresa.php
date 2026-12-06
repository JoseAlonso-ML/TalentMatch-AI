<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $table = 'empresas';
    protected $primaryKey = 'id_empresa';
    public $timestamps = false;
    protected $fillable = ['razon_social', 'ruc', 'sector', 'descripcion'];

    public function reclutadores()
    {
        return $this->hasMany(Usuario::class, 'id_empresa');
    }

    public function ofertas()
    {
        return $this->hasMany(Oferta::class, 'id_empresa');
    }
}
