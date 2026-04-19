<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Oficios / Cargos base
        Schema::create('oficios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('codigo_pila', 20)->nullable();
            $table->timestamps();
        });

        // Subgerencias / Departamentos organizacionales
        Schema::create('subgerencias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('centro_costos', 50)->nullable();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->timestamps();
        });

        // Cargos asociados (cargos reales dentro de la empresa)
        Schema::create('cargos_asociado', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('ciiu', 20)->nullable();
            $table->text('funciones')->nullable();
            $table->foreignId('oficio_id')->nullable()->constrained('oficios')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->nullable()->constrained('empresas_cliente')->nullOnDelete();
            $table->timestamps();
        });

        // Servicios
        Schema::create('servicios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->foreignId('subgerencia_id')->nullable()->constrained('subgerencias')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->timestamps();
        });

        // Servicios-Cargo (asignación de cargos a servicios con horarios)
        Schema::create('servicios_cargo', function (Blueprint $table) {
            $table->id();
            // Turno día
            $table->time('hora_inicio_dia')->nullable();
            $table->integer('personas_turno_dia')->default(0);
            $table->integer('horas_por_turno_dia')->default(0);
            // Turno noche
            $table->time('hora_inicio_noche')->nullable();
            $table->integer('personas_turno_noche')->default(0);
            $table->integer('horas_por_turno_noche')->default(0);
            // Total
            $table->integer('personas_total')->default(0);

            $table->foreignId('servicio_id')->constrained('servicios')->cascadeOnDelete();
            $table->foreignId('cargo_asociado_id')->constrained('cargos_asociado')->cascadeOnDelete();
            $table->foreignId('tipo_turno_id')->nullable()->constrained('tipos_turno')->nullOnDelete();
            $table->timestamps();
        });

        // Contratos de empresa
        Schema::create('contratos_empresa', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 50)->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_final')->nullable();
            $table->string('estado', 20)->default('activo'); // activo, inactivo, finalizado
            $table->boolean('con_prorroga')->default(false);
            $table->string('tipo_multiple', 20)->nullable();
            $table->integer('meses_prorroga')->default(0);
            $table->boolean('descuento_ausencia')->default(false);
            $table->integer('horas_descuento')->default(0);
            $table->string('manejo_incapacidades', 50)->nullable();
            $table->string('calculo_extras', 50)->nullable();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('tipo_contrato_laboral_id')->nullable()->constrained('tipos_contrato_laboral')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // Prórrogas de contrato
        Schema::create('prorrogas', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 50)->nullable();
            $table->date('fecha_inicio');
            $table->date('fecha_final');
            $table->string('estado', 20)->default('activo');
            $table->foreignId('contrato_empresa_id')->constrained('contratos_empresa')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prorrogas');
        Schema::dropIfExists('contratos_empresa');
        Schema::dropIfExists('servicios_cargo');
        Schema::dropIfExists('servicios');
        Schema::dropIfExists('cargos_asociado');
        Schema::dropIfExists('subgerencias');
        Schema::dropIfExists('oficios');
    }
};
