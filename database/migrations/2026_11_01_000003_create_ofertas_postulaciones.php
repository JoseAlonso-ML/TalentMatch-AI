<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tablas 7 y 8: ofertas y postulaciones (donde trabaja la IA)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ofertas', function (Blueprint $table) {
            $table->increments('id_oferta');
            $table->unsignedInteger('id_empresa');
            $table->unsignedInteger('id_reclutador');
            $table->string('titulo', 150);
            $table->string('area_departamento', 100)->nullable();
            $table->text('descripcion');
            $table->text('requisitos_tecnicos');
            $table->enum('modalidad', ['Presencial', 'Remoto', 'Híbrido'])->default('Presencial');
            $table->enum('estado', ['Activa', 'Cerrada'])->default('Activa');
            $table->timestamp('fecha_creacion')->useCurrent();

            $table->foreign('id_empresa')->references('id_empresa')->on('empresas')->cascadeOnDelete();
            $table->foreign('id_reclutador')->references('id_usuario')->on('usuarios');
        });

        Schema::create('postulaciones', function (Blueprint $table) {
            $table->increments('id_postulacion');
            $table->unsignedInteger('id_oferta');
            $table->unsignedInteger('id_perfil');
            $table->timestamp('fecha_postulacion')->useCurrent();
            $table->enum('estado', ['Pendiente', 'En Revisión', 'Seleccionado', 'Descartado'])->default('Pendiente');
            $table->decimal('score_matching', 5, 2)->nullable();
            $table->string('metodo_ia', 30)->nullable();   // nuevo: con que metodo se calculo el score
            $table->text('explicacion_ia')->nullable();

            // nuevo: un postulante no puede postular dos veces a la misma oferta
            $table->unique(['id_oferta', 'id_perfil']);

            $table->foreign('id_oferta')->references('id_oferta')->on('ofertas')->cascadeOnDelete();
            $table->foreign('id_perfil')->references('id_perfil')->on('perfiles')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postulaciones');
        Schema::dropIfExists('ofertas');
    }
};
