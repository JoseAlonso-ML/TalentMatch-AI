<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluacionExperta extends Model
{
    protected $table = 'evaluaciones_expertas';
    protected $primaryKey = 'id_evaluacion';
    public $timestamps = false;
    protected $fillable = ['id_oferta', 'id_perfil', 'relevancia', 'evaluador'];
}
