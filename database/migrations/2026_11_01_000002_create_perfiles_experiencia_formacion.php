<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tablas 4, 5 y 6: perfil del postulante (CV) y su historial
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perfiles', function (Blueprint $table) {
            $table->increments('id_perfil');
            $table->unsignedInteger('id_usuario')->unique(); // relacion 1:1
            $table->string('titular', 150);
            $table->text('habilidades')->nullable();          // nuevo: competencias para el matching
            $table->text('expectativa_laboral')->nullable();
            $table->string('archivo_cv', 255)->nullable();
            $table->timestamp('fecha_actualizacion')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->cascadeOnDelete();
        });

        Schema::create('experiencia_laboral', function (Blueprint $table) {
            $table->increments('id_experiencia');
            $table->unsignedInteger('id_perfil');
            $table->string('empresa', 150);
            $table->string('puesto', 150);
            $table->text('descripcion')->nullable();
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable(); // NULL = trabajo actual

            $table->foreign('id_perfil')->references('id_perfil')->on('perfiles')->cascadeOnDelete();
        });

        Schema::create('formacion_academica', function (Blueprint $table) {
            $table->increments('id_formacion');
            $table->unsignedInteger('id_perfil');
            $table->string('institucion', 150);
            $table->string('grado_obtenido', 100);
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();

            $table->foreign('id_perfil')->references('id_perfil')->on('perfiles')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formacion_academica');
        Schema::dropIfExists('experiencia_laboral');
        Schema::dropIfExists('perfiles');
    }
};
