<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Plantillas de horario
        Schema::create('plantillas_horario', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->timestamps();
        });

        // Franjas horarias (detalle de cada plantilla)
        Schema::create('franjas_horarias', function (Blueprint $table) {
            $table->id();
            $table->string('dia', 20); // lunes, martes, etc.
            $table->time('hora_inicio');
            $table->time('hora_final');
            $table->foreignId('plantilla_horario_id')->constrained('plantillas_horario')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['plantilla_horario_id', 'dia']);
        });

        // Turnos masivos (asignación por lote)
        Schema::create('turnos_masivos', function (Blueprint $table) {
            $table->id();
            $table->integer('anio');
            $table->integer('mes');
            // Jornada 1
            $table->time('hora_inicio_1')->nullable();
            $table->time('hora_fin_1')->nullable();
            // Jornada 2
            $table->boolean('jornada_2')->default(false);
            $table->time('hora_inicio_2')->nullable();
            $table->time('hora_fin_2')->nullable();
            // Estado
            $table->boolean('verificado')->default(false);
            $table->text('observaciones')->nullable();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('usuario_creacion_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['empresa_cliente_id', 'anio', 'mes']);
        });

        // Trabajadores asignados a turno masivo
        Schema::create('turnos_masivos_trabajadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('turno_masivo_id')->constrained('turnos_masivos')->cascadeOnDelete();
            $table->foreignId('contrato_asociado_id')->constrained('contratos_asociado')->cascadeOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['turno_masivo_id', 'contrato_asociado_id']);
        });

        // Días del turno masivo
        Schema::create('turnos_masivos_dias', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->foreignId('turno_masivo_id')->constrained('turnos_masivos')->cascadeOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['turno_masivo_id', 'fecha']);
        });

        // Turnos individuales de cada asociado
        Schema::create('turnos_asociado', function (Blueprint $table) {
            $table->id();
            // Horario programado
            $table->timestamp('fecha_inicio')->nullable();
            $table->timestamp('fecha_salida')->nullable();
            // Horario real
            $table->timestamp('fecha_inicio_real')->nullable();
            $table->timestamp('fecha_salida_real')->nullable();
            // Asistencia
            $table->boolean('asistio')->default(false);
            $table->string('tipo', 20)->default('0'); // 0=ordinario, 1=adicional, 2=cambio
            $table->string('tipo_inasistencia', 50)->nullable();
            $table->string('clase', 20)->nullable();
            // Horas calculadas
            $table->decimal('hora_nocturna', 8, 2)->default(0);
            $table->decimal('hora_diurna', 8, 2)->default(0);
            $table->decimal('hora_nocturna_festiva', 8, 2)->default(0);
            $table->decimal('hora_diurna_festiva', 8, 2)->default(0);
            $table->decimal('total_horas', 8, 2)->default(0);
            // Observaciones
            $table->text('observaciones')->nullable();
            $table->string('archivo')->nullable();
            $table->timestamp('fecha_creacion')->nullable();
            // FKs
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('contrato_asociado_id')->nullable()->constrained('contratos_asociado')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('turno_masivo_id')->nullable()->constrained('turnos_masivos')->nullOnDelete();
            $table->foreignId('asociado_cubrir_id')->nullable()->constrained('asociados')->nullOnDelete();
            $table->foreignId('perfil_contable_id')->nullable();
            $table->timestamps();

            $table->index(['asociado_id', 'fecha_inicio']);
            $table->index(['empresa_cliente_id', 'fecha_inicio']);
            $table->index(['contrato_asociado_id', 'fecha_inicio']);
        });

        // Archivo de importación de turnos
        Schema::create('archivos_turnos', function (Blueprint $table) {
            $table->id();
            $table->string('archivo');
            $table->timestamps();
        });

        // Importación de turnos (staging)
        Schema::create('importar_turnos', function (Blueprint $table) {
            $table->id();
            $table->timestamp('fecha_inicio_real')->nullable();
            $table->timestamp('fecha_salida_real')->nullable();
            $table->text('observaciones')->nullable();
            $table->string('estado', 20)->default('pendiente');
            $table->string('estado_importacion', 20)->default('pendiente');
            $table->foreignId('contrato_asociado_id')->nullable()->constrained('contratos_asociado')->nullOnDelete();
            $table->foreignId('asociado_id')->nullable()->constrained('asociados')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('archivo_turno_id')->nullable()->constrained('archivos_turnos')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('importar_turnos');
        Schema::dropIfExists('archivos_turnos');
        Schema::dropIfExists('turnos_asociado');
        Schema::dropIfExists('turnos_masivos_dias');
        Schema::dropIfExists('turnos_masivos_trabajadores');
        Schema::dropIfExists('turnos_masivos');
        Schema::dropIfExists('franjas_horarias');
        Schema::dropIfExists('plantillas_horario');
    }
};
