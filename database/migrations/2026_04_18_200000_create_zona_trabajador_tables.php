<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Períodos de encuesta de satisfacción
        Schema::create('periodos_encuesta', function (Blueprint $table) {
            $table->id();
            $table->string('periodo', 100);
            $table->date('fecha_inicio');
            $table->date('fecha_final');
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->timestamps();
        });

        // Encuestas de satisfacción
        Schema::create('satisfaccion', function (Blueprint $table) {
            $table->id();
            $table->string('p1', 20)->nullable();
            $table->string('p2', 20)->nullable();
            $table->string('p3', 20)->nullable();
            $table->string('p4', 20)->nullable();
            $table->string('p5', 20)->nullable();
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('periodo_encuesta_id')->constrained('periodos_encuesta')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['asociado_id', 'periodo_encuesta_id']);
        });

        // Inconvenientes / Solicitudes del trabajador
        Schema::create('inconvenientes', function (Blueprint $table) {
            $table->id();
            $table->timestamp('fecha_creacion')->nullable();
            $table->string('tipo_solicitud', 50)->nullable();
            $table->string('prioridad', 20)->nullable();
            $table->string('asunto', 200);
            $table->text('descripcion')->nullable();
            $table->text('hallazgos')->nullable();
            $table->date('fecha_respuesta')->nullable();
            $table->string('estado', 20)->default('pendiente');
            $table->foreignId('solicitante_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('revisado_por_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Períodos de evaluación 360
        Schema::create('periodos_360', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->date('fecha_inicio');
            $table->date('fecha_final');
            $table->text('obs_interventor')->nullable();
            $table->integer('min_completitud')->default(0);
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('interventor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Formularios 360
        Schema::create('forms_360', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamp('fecha_creacion')->nullable();
            $table->boolean('activo')->default(true);
            $table->string('relacion', 50)->nullable();
            $table->foreignId('usuario_creacion_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->timestamps();
        });

        // Competencias 360
        Schema::create('competencias_360', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('form_360_id')->nullable()->constrained('forms_360')->nullOnDelete();
            $table->timestamps();
        });

        // Preguntas 360
        Schema::create('preguntas_360', function (Blueprint $table) {
            $table->id();
            $table->text('pregunta');
            $table->timestamp('fecha_creacion')->nullable();
            $table->foreignId('competencia_360_id')->constrained('competencias_360')->cascadeOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('usuario_creacion_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Evaluaciones 360
        Schema::create('evaluaciones_360', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_evaluacion')->nullable();
            $table->decimal('resultado', 8, 2)->default(0);
            $table->text('obs_evaluador')->nullable();
            $table->boolean('revisado')->default(false);
            $table->text('obs_interventor')->nullable();
            $table->foreignId('periodo_360_id')->constrained('periodos_360')->cascadeOnDelete();
            $table->foreignId('evaluado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('evaluador_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('interventor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('form_360_id')->nullable()->constrained('forms_360')->nullOnDelete();
            $table->timestamps();
        });

        // Respuestas 360
        Schema::create('respuestas_360', function (Blueprint $table) {
            $table->id();
            $table->string('respuesta', 20)->nullable();
            $table->foreignId('evaluacion_360_id')->constrained('evaluaciones_360')->cascadeOnDelete();
            $table->foreignId('pregunta_360_id')->constrained('preguntas_360')->cascadeOnDelete();
            $table->timestamps();
        });

        // Desempeño (evaluaciones de desempeño)
        Schema::create('desempenio', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_evaluacion')->nullable();
            $table->string('periodo', 50)->nullable();
            $table->decimal('resultado', 8, 2)->default(0);
            $table->string('cargo_nombre', 150)->nullable();
            $table->string('subgerencia_nombre', 150)->nullable();
            // Criterios de evaluación (c1..c17 y sus sub-campos)
            $table->decimal('c1', 5, 2)->default(0);
            $table->decimal('c2', 5, 2)->default(0);
            $table->decimal('c3', 5, 2)->default(0);
            $table->decimal('c4', 5, 2)->default(0);
            $table->decimal('c5', 5, 2)->default(0);
            $table->decimal('c6', 5, 2)->default(0);
            $table->decimal('c7', 5, 2)->default(0);
            $table->decimal('c8', 5, 2)->default(0);
            $table->decimal('c9', 5, 2)->default(0);
            $table->decimal('c10', 5, 2)->default(0);
            $table->decimal('c11', 5, 2)->default(0);
            $table->decimal('c12', 5, 2)->default(0);
            $table->decimal('c13', 5, 2)->default(0);
            $table->decimal('c14', 5, 2)->default(0);
            $table->decimal('c15', 5, 2)->default(0);
            $table->decimal('c16', 5, 2)->default(0);
            $table->decimal('c17', 5, 2)->default(0);
            // Sub-campos de criterios (almacenados como JSON para flexibilidad)
            $table->json('criterios_detalle')->nullable();
            // Compromisos y observaciones
            $table->text('compromisos')->nullable();
            $table->date('fecha_compromiso')->nullable();
            $table->text('obs_evaluador')->nullable();
            $table->string('certificado')->nullable();
            $table->string('foto_certificado')->nullable();
            $table->boolean('de_acuerdo')->default(false);
            $table->text('justificacion')->nullable();
            $table->boolean('revisado')->default(false);
            $table->text('obs_revision')->nullable();
            // FKs
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('evaluador_uno_id')->nullable()->constrained('asociados')->nullOnDelete();
            $table->foreignId('evaluador_dos_id')->nullable()->constrained('asociados')->nullOnDelete();
            $table->foreignId('usuario_creacion_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('interventor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['asociado_id', 'periodo']);
        });

        // Desempeño interventoría
        Schema::create('desempenio_interventoria', function (Blueprint $table) {
            $table->id();
            $table->string('periodo', 50)->nullable();
            $table->text('observacion')->nullable();
            $table->date('fecha')->nullable();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('interventor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('desempenio_interventoria');
        Schema::dropIfExists('desempenio');
        Schema::dropIfExists('respuestas_360');
        Schema::dropIfExists('evaluaciones_360');
        Schema::dropIfExists('preguntas_360');
        Schema::dropIfExists('competencias_360');
        Schema::dropIfExists('forms_360');
        Schema::dropIfExists('periodos_360');
        Schema::dropIfExists('inconvenientes');
        Schema::dropIfExists('satisfaccion');
        Schema::dropIfExists('periodos_encuesta');
    }
};
