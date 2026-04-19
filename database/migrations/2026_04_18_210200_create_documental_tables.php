<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Áreas documentales
        Schema::create('doc_areas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('abreviatura', 20)->nullable();
            $table->timestamps();
        });

        // Asociaciones documentales
        Schema::create('doc_asociaciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('abreviatura', 20)->nullable();
            $table->timestamps();
        });

        // CPT documental
        Schema::create('doc_cpt', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('abreviatura', 20)->nullable();
            $table->foreignId('doc_asociacion_id')->nullable()->constrained('doc_asociaciones')->nullOnDelete();
            $table->timestamps();
        });

        // Tipos de documentos (gestión documental)
        Schema::create('doc_tipos_documentos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->boolean('necesita_respuesta')->default(false);
            $table->integer('dias_respuesta')->default(0);
            $table->timestamps();
        });

        // Estantes
        Schema::create('doc_estantes', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20);
            $table->timestamps();
        });

        // Bandejas
        Schema::create('doc_bandejas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20);
            $table->foreignId('doc_estante_id')->constrained('doc_estantes')->cascadeOnDelete();
            $table->timestamps();
        });

        // AZ (índice de archivo)
        Schema::create('doc_az', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20);
            $table->foreignId('doc_area_id')->nullable()->constrained('doc_areas')->nullOnDelete();
            $table->foreignId('doc_bandeja_id')->nullable()->constrained('doc_bandejas')->nullOnDelete();
            $table->timestamps();
        });

        // Documentos de llegada (correspondencia entrante)
        Schema::create('doc_llegada', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_recibido');
            $table->string('radicado', 50)->nullable()->index();
            $table->integer('numero_folios')->default(0);
            $table->string('origen_nombre', 150)->nullable();
            $table->string('origen_documento', 20)->nullable();
            $table->text('asunto')->nullable();
            $table->string('cargo', 100)->nullable();
            $table->string('destinatario', 150)->nullable();
            $table->string('firma_recibido', 150)->nullable();
            $table->string('archivo')->nullable();
            $table->text('anexos')->nullable();
            $table->boolean('necesita_respuesta')->default(false);
            $table->date('fecha_programada_respuesta')->nullable();
            $table->string('urgencia', 20)->default('normal');
            $table->text('obs_redireccion')->nullable();
            $table->foreignId('doc_asociacion_id')->nullable()->constrained('doc_asociaciones')->nullOnDelete();
            $table->foreignId('doc_area_id')->nullable()->constrained('doc_areas')->nullOnDelete();
            $table->timestamps();
        });

        // Documentos de salida (correspondencia saliente)
        Schema::create('doc_salida', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_elaboracion')->nullable();
            $table->integer('anio')->nullable();
            $table->integer('consecutivo')->default(0);
            $table->string('radicado', 50)->nullable()->index();
            $table->string('destino', 150)->nullable();
            $table->text('concepto')->nullable();
            $table->string('quien_proyecta', 150)->nullable();
            $table->string('entregado_a', 150)->nullable();
            $table->string('firma_recibido', 150)->nullable();
            $table->string('archivo_file')->nullable();
            $table->text('anexos')->nullable();
            $table->string('recepcion', 100)->nullable();
            $table->date('fecha_recibido')->nullable();
            $table->string('archivo')->nullable();
            $table->string('nombre', 150)->nullable();
            $table->string('numero_az', 20)->nullable();
            $table->foreignId('doc_tipo_documento_id')->nullable()->constrained('doc_tipos_documentos')->nullOnDelete();
            $table->foreignId('doc_asociacion_id')->nullable()->constrained('doc_asociaciones')->nullOnDelete();
            $table->foreignId('doc_cpt_id')->nullable()->constrained('doc_cpt')->nullOnDelete();
            $table->foreignId('doc_area_id')->nullable()->constrained('doc_areas')->nullOnDelete();
            $table->foreignId('doc_llegada_id')->nullable()->constrained('doc_llegada')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doc_salida');
        Schema::dropIfExists('doc_llegada');
        Schema::dropIfExists('doc_az');
        Schema::dropIfExists('doc_bandejas');
        Schema::dropIfExists('doc_estantes');
        Schema::dropIfExists('doc_tipos_documentos');
        Schema::dropIfExists('doc_cpt');
        Schema::dropIfExists('doc_asociaciones');
        Schema::dropIfExists('doc_areas');
    }
};
