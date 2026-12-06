<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tablas nuevas del Avance 2: bitacora de IA y etiquetas para el experimento
return new class extends Migration
{
    public function up(): void
    {
        // registro de cada llamada a un metodo de matching (entrada, salida, tiempo, configuracion)
        Schema::create('ia_interacciones', function (Blueprint $table) {
            $table->increments('id_interaccion');
            $table->unsignedInteger('id_oferta')->nullable();
            $table->unsignedInteger('id_perfil')->nullable();
            $table->unsignedInteger('id_postulacion')->nullable();
            $table->string('metodo', 30);              // palabras_clave | embeddings | llm
            $table->string('modelo', 60);              // ej. gemini-embedding-2
            $table->json('parametros')->nullable();    // temperatura, version del prompt, etc. (sin claves API)
            $table->text('entrada');                   // texto anonimizado enviado
            $table->longText('salida')->nullable();    // respuesta recibida
            $table->decimal('score', 5, 2)->nullable();
            $table->unsignedInteger('tiempo_ms')->default(0);
            $table->enum('estado', ['ok', 'error'])->default('ok');
            $table->string('mensaje_error', 255)->nullable();
            $table->string('origen', 20)->default('app'); // app | experimento
            $table->timestamp('fecha')->useCurrent();

            $table->foreign('id_oferta')->references('id_oferta')->on('ofertas')->nullOnDelete();
            $table->foreign('id_perfil')->references('id_perfil')->on('perfiles')->nullOnDelete();
            $table->foreign('id_postulacion')->references('id_postulacion')->on('postulaciones')->nullOnDelete();
        });

        // relevancia asignada por juicio experto (0 = no adecuado, 1 = parcial, 2 = adecuado)
        Schema::create('evaluaciones_expertas', function (Blueprint $table) {
            $table->increments('id_evaluacion');
            $table->unsignedInteger('id_oferta');
            $table->unsignedInteger('id_perfil');
            $table->tinyInteger('relevancia');
            $table->string('evaluador', 60)->default('equipo');

            $table->unique(['id_oferta', 'id_perfil']);
            $table->foreign('id_oferta')->references('id_oferta')->on('ofertas')->cascadeOnDelete();
            $table->foreign('id_perfil')->references('id_perfil')->on('perfiles')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluaciones_expertas');
        Schema::dropIfExists('ia_interacciones');
    }
};
