<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Novedades laborales
        Schema::create('novedades', function (Blueprint $table) {
            $table->id();
            $table->text('descripcion')->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->time('hora_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->time('hora_fin')->nullable();
            $table->decimal('horas_totales_permiso', 8, 2)->default(0);
            $table->date('fecha_cambio_inicio')->nullable();
            $table->date('fecha_cambio_fin')->nullable();
            $table->text('observaciones')->nullable();
            $table->boolean('verificado')->default(false);
            $table->date('fecha_recibido')->nullable();
            $table->integer('total_dias')->default(0);
            $table->string('estado', 20)->default('pendiente');

            // Incapacidad
            $table->string('diagnostico_codigo', 20)->nullable();
            $table->string('codigo_eps', 20)->nullable();
            $table->boolean('prorroga')->default(false);
            $table->string('codigo_novedad', 20)->nullable();
            $table->boolean('incapacidad_180')->default(false);
            $table->string('soporte_digital')->nullable();

            // Radicación
            $table->date('fecha_envio')->nullable();
            $table->date('fecha_radicado')->nullable();
            $table->date('fecha_cobro')->nullable();
            $table->text('respuesta')->nullable();
            $table->timestamp('fecha_creacion')->nullable();

            // Reemplazo
            $table->foreignId('asociado_remplazo_id')->nullable()->constrained('asociados')->nullOnDelete();
            $table->foreignId('contrato_remplazo_id')->nullable()->constrained('contratos_asociado')->nullOnDelete();
            $table->date('fecha_inicio_remplazo')->nullable();
            $table->date('fecha_final_remplazo')->nullable();

            // FKs
            $table->foreignId('tipo_novedad_id')->nullable()->constrained('tipos_novedad')->nullOnDelete();
            $table->foreignId('contrato_asociado_id')->nullable()->constrained('contratos_asociado')->nullOnDelete();
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('contrato_empresa_id')->nullable()->constrained('contratos_empresa')->nullOnDelete();
            $table->foreignId('motivo_retiro_id')->nullable()->constrained('motivos_retiro')->nullOnDelete();
            $table->string('manejo_incapacidad', 50)->nullable();

            $table->timestamps();

            $table->index(['asociado_id', 'fecha_inicio']);
            $table->index(['empresa_cliente_id', 'fecha_inicio']);
        });

        // Cobro de incapacidades
        Schema::create('cobros_incapacidad', function (Blueprint $table) {
            $table->id();
            $table->string('numero_incapacidad', 50)->nullable();
            $table->integer('dias_empresa_cubre')->default(0);
            $table->decimal('valor_empresa_cubre', 15, 2)->default(0);
            $table->integer('dias_entidad_cubre')->default(0);
            $table->decimal('valor_entidad_cubre', 15, 2)->default(0);
            $table->string('soporte_aux')->nullable();
            $table->boolean('inc_transcrita')->default(false);
            $table->string('radicado_transcripcion', 50)->nullable();
            $table->date('fecha_radicado_transcripcion')->nullable();
            $table->date('fecha_respuesta_transcripcion')->nullable();
            $table->string('radicado_cobro', 50)->nullable();
            $table->date('fecha_radicado_cobro')->nullable();
            $table->date('fecha_respuesta_cobro')->nullable();
            $table->string('radicado_respuesta_entidad', 50)->nullable();
            $table->integer('dias_entidad_reconoce')->default(0);
            $table->decimal('valor_entidad_reconoce', 15, 2)->default(0);
            $table->date('fecha_entidad_paga')->nullable();
            $table->text('observacion_respuesta_entidad')->nullable();
            $table->decimal('valor_pago_entidad', 15, 2)->default(0);
            $table->text('observacion_pago_entidad')->nullable();
            $table->boolean('prorroga_cobro')->default(false);
            $table->integer('total_dias')->default(0);
            $table->boolean('mayor_180')->default(false);

            $table->foreignId('novedad_id')->nullable()->constrained('novedades')->nullOnDelete();
            $table->foreignId('eps_id')->nullable()->constrained('eps')->nullOnDelete();
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('contrato_asociado_id')->nullable()->constrained('contratos_asociado')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('diagnostico_id')->nullable()->constrained('diagnosticos')->nullOnDelete();
            $table->timestamps();
        });

        // Entregas de dotación
        Schema::create('entregas_dotacion', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->text('observacion')->nullable();
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->timestamps();
        });

        // Dotaciones (detalle de cada entrega)
        Schema::create('dotaciones', function (Blueprint $table) {
            $table->id();
            $table->string('talla', 20)->nullable();
            $table->integer('cantidad')->default(1);
            $table->boolean('entregado')->default(false);
            $table->foreignId('tipo_dotacion_id')->constrained('tipos_dotacion')->cascadeOnDelete();
            $table->foreignId('entrega_dotacion_id')->constrained('entregas_dotacion')->cascadeOnDelete();
            $table->timestamps();
        });

        // Importación masiva de trabajadores (staging)
        Schema::create('carga_trabajadores_excel', function (Blueprint $table) {
            $table->id();
            $table->json('data')->nullable();
            $table->string('estado', 20)->default('pendiente');
            $table->text('errores')->nullable();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carga_trabajadores_excel');
        Schema::dropIfExists('dotaciones');
        Schema::dropIfExists('entregas_dotacion');
        Schema::dropIfExists('cobros_incapacidad');
        Schema::dropIfExists('novedades');
    }
};
