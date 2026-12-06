<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tablas 1, 2 y 3 del Avance 1: roles, empresas y usuarios
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->increments('id_rol');
            $table->string('nombre_rol', 50)->unique();
        });

        Schema::create('empresas', function (Blueprint $table) {
            $table->increments('id_empresa');
            $table->string('razon_social', 150);
            $table->char('ruc', 11)->unique();
            $table->string('sector', 100)->nullable();
            $table->text('descripcion')->nullable();
            $table->timestamp('fecha_registro')->useCurrent();
        });

        Schema::create('usuarios', function (Blueprint $table) {
            $table->increments('id_usuario');
            $table->unsignedInteger('id_rol');
            $table->unsignedInteger('id_empresa')->nullable(); // solo reclutadores
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('correo', 100)->unique();
            $table->string('contrasena', 255);              // hash bcrypt
            $table->boolean('activo')->default(true);       // nuevo en Avance 2
            $table->rememberToken();
            $table->timestamp('fecha_registro')->useCurrent();

            $table->foreign('id_rol')->references('id_rol')->on('roles');
            $table->foreign('id_empresa')->references('id_empresa')->on('empresas')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
        Schema::dropIfExists('empresas');
        Schema::dropIfExists('roles');
    }
};
