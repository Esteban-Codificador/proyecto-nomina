<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hijos del asociado
        Schema::create('hijos_asociado', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->date('fecha_nacimiento')->nullable();
            $table->string('genero', 20)->nullable();
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->timestamps();
        });

        // Estudios del asociado
        Schema::create('estudios', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 200)->nullable();
            $table->integer('anio')->nullable();
            $table->string('tipo_estudio', 50)->nullable();
            $table->string('archivo')->nullable();
            $table->boolean('verificado')->default(false);
            $table->date('fecha_ultima_certificacion')->nullable();
            $table->string('folio', 20)->nullable();
            $table->string('libro', 20)->nullable();
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('institucion_educativa_id')->nullable()->constrained('instituciones_educativas')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->nullable()->constrained('empresas_cliente')->nullOnDelete();
            $table->timestamps();
        });

        // Cursos del asociado
        Schema::create('cursos_asociado', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('curso_id')->constrained('cursos')->cascadeOnDelete();
            $table->date('fecha')->nullable();
            $table->string('certificado')->nullable();
            $table->timestamps();

            $table->unique(['asociado_id', 'curso_id']);
        });

        // Diagnósticos médicos (catálogo CIE-10)
        Schema::create('diagnosticos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->index();
            $table->string('nombre', 250);
            $table->timestamps();
        });

        // Condiciones especiales del trabajador
        Schema::create('condiciones_especiales_trabajador', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion');
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->timestamps();
        });

        // Comentarios en contratos
        Schema::create('comentarios_contrato_asociado', function (Blueprint $table) {
            $table->id();
            $table->text('comentario');
            $table->foreignId('contrato_asociado_id')->constrained('contratos_asociado')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Soportes (documentos adjuntos)
        Schema::create('soportes', function (Blueprint $table) {
            $table->id();
            $table->string('archivo');
            $table->string('descripcion')->nullable();
            $table->boolean('aplica')->default(true);
            $table->foreignId('contrato_asociado_id')->nullable()->constrained('contratos_asociado')->cascadeOnDelete();
            $table->foreignId('tipo_soporte_id')->nullable();
            $table->timestamps();
        });

        // Tipo de soporte
        Schema::create('tipos_soporte', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // Encuesta PESV (Plan Estratégico de Seguridad Vial)
        Schema::create('encuestas_pesv', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->date('fecha_encuesta');
            // Preguntas 1 a 19 (respuestas genéricas)
            $table->string('pregunta_1')->nullable();
            $table->string('pregunta_2')->nullable();
            $table->string('pregunta_3')->nullable();
            $table->string('pregunta_4')->nullable();
            $table->string('pregunta_5')->nullable();
            $table->string('pregunta_6')->nullable();
            $table->string('pregunta_7')->nullable();
            $table->string('pregunta_8')->nullable();
            $table->string('pregunta_9')->nullable();
            $table->string('pregunta_10')->nullable();
            $table->string('pregunta_11')->nullable();
            $table->string('pregunta_12')->nullable();
            $table->string('pregunta_13')->nullable();
            $table->string('pregunta_14')->nullable();
            $table->string('pregunta_15')->nullable();
            $table->string('pregunta_16')->nullable();
            $table->string('pregunta_17')->nullable();
            $table->string('pregunta_18')->nullable();
            $table->string('pregunta_19')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('encuestas_pesv');
        Schema::dropIfExists('tipos_soporte');
        Schema::dropIfExists('soportes');
        Schema::dropIfExists('comentarios_contrato_asociado');
        Schema::dropIfExists('condiciones_especiales_trabajador');
        Schema::dropIfExists('diagnosticos');
        Schema::dropIfExists('cursos_asociado');
        Schema::dropIfExists('estudios');
        Schema::dropIfExists('hijos_asociado');
    }
};
