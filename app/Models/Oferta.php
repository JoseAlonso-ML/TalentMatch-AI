<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Oferta extends Model
{
    protected $table = 'ofertas';
    protected $primaryKey = 'id_oferta';
    public $timestamps = false;
    protected $fillable = ['id_empresa', 'id_reclutador', 'titulo', 'area_departamento', 'descripcion',
                           'requisitos_tecnicos', 'modalidad', 'estado'];

    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'id_empresa');
    }

    public function reclutador()
    {
        return $this->belongsTo(Usuario::class, 'id_reclutador');
    }

    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class, 'id_oferta');
    }

    public function textoParaIA()
    {
        return "Puesto: {$this->titulo}\nArea: {$this->area_departamento}\n"
             . "Descripcion: {$this->descripcion}\nRequisitos: {$this->requisitos_tecnicos}";
    }
}
