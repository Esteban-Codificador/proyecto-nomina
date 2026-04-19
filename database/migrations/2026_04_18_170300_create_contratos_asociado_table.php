<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contratos_asociado', function (Blueprint $table) {
            $table->id();

            // Datos del contrato
            $table->date('fecha_inicio');
            $table->date('fecha_final')->nullable();
            $table->boolean('indefinido')->default(false);
            $table->decimal('sueldo_base', 15, 2)->default(0);
            $table->decimal('compensacion_basica', 15, 2)->default(0);
            $table->boolean('salario_integral')->default(false);
            $table->string('centro_costos', 50)->nullable();
            $table->string('sub_centro_costos', 50)->nullable();

            // Configuración
            $table->string('estado', 20)->default('activo'); // activo, inactivo, liquidado
            $table->boolean('verificado')->default(false);
            $table->boolean('check_activo')->default(true);
            $table->string('tipo_vacaciones', 30)->nullable();
            $table->boolean('extras')->default(false);
            $table->boolean('recargos')->default(false);
            $table->boolean('pago_aux_transporte')->default(true);
            $table->boolean('activos')->default(false);
            $table->text('clausula_adicional')->nullable();
            $table->text('clausula')->nullable();
            $table->string('adicional', 100)->nullable();
            $table->boolean('pension_alto_riesgo')->default(false);
            $table->string('instalaciones', 100)->nullable();
            $table->string('actividad_profesional', 100)->nullable();
            $table->string('mano_obra_local', 100)->nullable();
            $table->boolean('actualizar_datos')->default(false);
            $table->string('regimen_tributario', 50)->nullable();
            $table->boolean('responsable_iva')->default(false);
            $table->string('oficina', 100)->nullable();
            $table->string('codigo_proyecto', 50)->nullable();

            // Precios horas
            $table->decimal('precio_hora_diurna', 15, 2)->default(0);
            $table->decimal('precio_hora_nocturna', 15, 2)->default(0);
            $table->decimal('precio_hora_diurna_festiva', 15, 2)->default(0);
            $table->decimal('precio_hora_nocturna_festiva', 15, 2)->default(0);
            $table->decimal('valor_extras_nocturnas', 15, 2)->default(0);
            $table->decimal('precio_extra_nocturna_festiva', 15, 2)->default(0);
            $table->decimal('precio_extra_diurna_festiva', 15, 2)->default(0);
            $table->decimal('precio_extra_nocturna', 15, 2)->default(0);
            $table->decimal('precio_extra_diurna', 15, 2)->default(0);

            // Ecopetrol (campos específicos)
            $table->decimal('ecopetrol_alimentacion', 15, 2)->default(0);
            $table->decimal('ecopetrol_alimentacion_amaneciendo', 15, 2)->default(0);
            $table->decimal('ecopetrol_transporte', 15, 2)->default(0);
            $table->string('ecopetrol_ubicacion', 100)->nullable();

            // Formato contrato
            $table->date('fecha_inicio_formato')->nullable();
            $table->date('fecha_final_formato')->nullable();
            $table->string('tipo_formato', 50)->nullable();
            $table->string('servicio_cargo_formato', 100)->nullable();
            $table->decimal('compensacion_basica_formato', 15, 2)->default(0);
            $table->string('superior', 150)->nullable();

            // Firma digital
            $table->string('estado_firma', 20)->nullable();
            $table->string('code_contrato', 100)->nullable();
            $table->string('url_firma')->nullable();
            $table->string('hash', 100)->nullable();
            $table->text('observation_firma')->nullable();
            $table->string('url_whatsapp')->nullable();
            $table->string('massive_hash', 100)->nullable();
            $table->boolean('flag_send')->default(false);
            $table->timestamp('date_send')->nullable();

            // FKs
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('servicio_cargo_id')->nullable()->constrained('servicios_cargo')->nullOnDelete();
            $table->foreignId('contrato_empresa_id')->nullable()->constrained('contratos_empresa')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('nivel_riesgo_id')->nullable()->constrained('riesgos_profesionales')->nullOnDelete();
            $table->foreignId('tipo_contrato_laboral_id')->nullable()->constrained('tipos_contrato_laboral')->nullOnDelete();
            $table->foreignId('tipo_puc_id')->nullable()->constrained('tipos_puc')->nullOnDelete();
            $table->foreignId('tipo_labor_id')->nullable()->constrained('tipos_labor')->nullOnDelete();
            $table->foreignId('tipo_vinculacion_id')->nullable()->constrained('tipos_vinculacion')->nullOnDelete();
            $table->foreignId('perfil_contable_id')->nullable();
            $table->foreignId('escala_salarial_id')->nullable();
            $table->foreignId('bonos_id')->nullable();
            $table->string('condicion_trabajador', 50)->nullable();
            $table->string('tipo', 30)->nullable();
            $table->string('liquidacion', 30)->nullable();

            $table->timestamp('fecha_creacion')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['asociado_id', 'estado']);
            $table->index(['empresa_cliente_id', 'estado']);
        });

        // Historial de contratos (auditoría)
        Schema::create('contratos_asociado_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contrato_asociado_id')->constrained('contratos_asociado')->cascadeOnDelete();
            $table->string('action', 30); // create, update, delete
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('data')->nullable();
            $table->timestamps();

            $table->index(['contrato_asociado_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contratos_asociado_history');
        Schema::dropIfExists('contratos_asociado');
    }
};
