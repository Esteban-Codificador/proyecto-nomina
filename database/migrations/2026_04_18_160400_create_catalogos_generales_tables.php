<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tipos de documentos de identidad
        Schema::create('tipos_documentos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // Tipos de empresa
        Schema::create('tipos_empresa', function (Blueprint $table) {
            $table->id();
            $table->string('sigla', 20)->nullable();
            $table->string('nombre');
            $table->timestamps();
        });

        // Tipos de contrato laboral
        Schema::create('tipos_contrato_laboral', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // Tipos de vinculación
        Schema::create('tipos_vinculacion', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // Tipos de labor
        Schema::create('tipos_labor', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // Profesiones
        Schema::create('profesiones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // Motivos de retiro
        Schema::create('motivos_retiro', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // Festivos
        Schema::create('festivos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha')->index();
            $table->string('descripcion')->nullable();
            $table->timestamps();

            $table->unique('fecha');
        });

        // Horas al mes (configuración de jornadas)
        Schema::create('horas_mes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->integer('horas');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // Tipos de hora extra
        Schema::create('tipos_hora_extra', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->decimal('porcentaje_recargo', 8, 4)->default(0);
            $table->timestamps();
        });

        // Tipos de turno
        Schema::create('tipos_turno', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // Tipos de novedad
        Schema::create('tipos_novedad', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // Tipos de dotación
        Schema::create('tipos_dotacion', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('unidad', 20)->nullable();
            $table->timestamps();
        });

        // Tipos de amortización
        Schema::create('tipos_amortizacion', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // Tipos de pagos
        Schema::create('tipos_pago', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // Tipos de pensionados
        Schema::create('tipos_pensionado', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // Instituciones educativas
        Schema::create('instituciones_educativas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('tipo_entidad', 50)->nullable();
            $table->timestamps();
        });

        // Juzgados
        Schema::create('juzgados', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->nullable();
            $table->string('nombre');
            $table->timestamps();
        });

        // Cursos de capacitación
        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->unsignedBigInteger('empresa_cliente_id')->nullable()->index();
            $table->timestamps();
        });

        // Tipos de ingresos (nómina)
        Schema::create('tipos_ingreso', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->boolean('es_salarial')->default(false);
            $table->boolean('es_extra_nomina')->default(false);
            $table->boolean('habilitado')->default(true);
            $table->boolean('renta_exenta')->default(false);
            $table->string('tipo_interno', 50)->nullable();
            $table->foreignId('puc_id')->nullable()->constrained('puc')->nullOnDelete();
            $table->foreignId('tipo_retencion_id')->nullable()->constrained('tipos_retencion')->nullOnDelete();
            $table->timestamps();
        });

        // Tipos de egresos (nómina)
        Schema::create('tipos_egreso', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->boolean('es_prestacional')->default(false);
            $table->boolean('habilitado')->default(true);
            $table->string('tipo_interno', 50)->nullable();
            $table->string('nit_para_contabilizar', 20)->nullable();
            $table->string('nit', 20)->nullable();
            $table->string('nit_secundario', 20)->nullable();
            $table->foreignId('puc_id')->nullable()->constrained('puc')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipos_egreso');
        Schema::dropIfExists('tipos_ingreso');
        Schema::dropIfExists('cursos');
        Schema::dropIfExists('juzgados');
        Schema::dropIfExists('instituciones_educativas');
        Schema::dropIfExists('tipos_pensionado');
        Schema::dropIfExists('tipos_pago');
        Schema::dropIfExists('tipos_amortizacion');
        Schema::dropIfExists('tipos_dotacion');
        Schema::dropIfExists('tipos_novedad');
        Schema::dropIfExists('tipos_turno');
        Schema::dropIfExists('tipos_hora_extra');
        Schema::dropIfExists('horas_mes');
        Schema::dropIfExists('festivos');
        Schema::dropIfExists('motivos_retiro');
        Schema::dropIfExists('profesiones');
        Schema::dropIfExists('tipos_labor');
        Schema::dropIfExists('tipos_vinculacion');
        Schema::dropIfExists('tipos_contrato_laboral');
        Schema::dropIfExists('tipos_empresa');
        Schema::dropIfExists('tipos_documentos');
    }
};
