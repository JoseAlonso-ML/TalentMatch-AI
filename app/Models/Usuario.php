<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;

    // la columna de la contraseña se llama "contrasena" (Avance 1)
    protected $authPasswordName = 'contrasena';

    protected $fillable = ['id_rol', 'id_empresa', 'nombres', 'apellidos', 'correo', 'contrasena', 'activo'];
    protected $hidden = ['contrasena', 'remember_token'];
    protected $casts = ['contrasena' => 'hashed', 'activo' => 'boolean'];

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol');
    }

    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'id_empresa');
    }

    public function perfil()
    {
        return $this->hasOne(Perfil::class, 'id_usuario');
    }

    public function esAdmin()      { return $this->id_rol == Rol::ADMINISTRADOR; }
    public function esReclutador() { return $this->id_rol == Rol::RECLUTADOR; }
    public function esPostulante() { return $this->id_rol == Rol::POSTULANTE; }

    public function nombreCompleto()
    {
        return $this->nombres . ' ' . $this->apellidos;
    }
}
