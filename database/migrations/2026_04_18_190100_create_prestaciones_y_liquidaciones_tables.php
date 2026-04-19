<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Liquidaciones masivas
        Schema::create('liquidaciones_masivas', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_min')->nullable();
            $table->date('fecha_max')->nullable();
            $table->string('estado', 30)->default('creada');
            $table->boolean('enviado')->default(false);
            $table->boolean('visible')->default(true);
            $table->boolean('check_vacas_riesgo')->default(false);
            // Fechas de flujo
            $table->timestamp('fecha_creacion')->nullable();
            $table->timestamp('fecha_aprobo')->nullable();
            $table->timestamp('fecha_contabilizacion')->nullable();
            $table->timestamp('fecha_pago')->nullable();
            $table->timestamp('fecha_desaprobo')->nullable();
            // Usuarios de flujo
            $table->foreignId('usuario_creacion_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('usuario_aprobo_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('usuario_contabilizo_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('usuario_pago_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('usuario_desaprobo_id')->nullable()->constrained('users')->nullOnDelete();
            // Contabilidad
            $table->string('numero_documento', 30)->nullable();
            $table->string('tipo_nota', 20)->nullable();
            $table->string('nota', 100)->nullable();
            $table->string('tipo_comprobante', 20)->nullable();
            $table->string('codigo_comprobante', 20)->nullable();
            // FKs
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('forma_pago_id')->nullable()->constrained('formas_pago')->nullOnDelete();
            $table->timestamps();
        });

        // Liquidaciones individuales
        Schema::create('liquidaciones', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_inicio');
            $table->date('fecha_final');
            $table->integer('total_dias')->default(0);
            $table->integer('dias_ausencias')->default(0);
            $table->integer('dias_pnr')->default(0);
            $table->integer('dias_suspension')->default(0);
            $table->decimal('total_ingresos', 15, 2)->default(0);
            $table->decimal('total_egresos', 15, 2)->default(0);
            $table->decimal('total_neto', 15, 2)->default(0);
            $table->decimal('indemnizacion', 15, 2)->default(0);
            $table->decimal('ingresos_nomina', 15, 2)->default(0);
            $table->decimal('total_nomina', 15, 2)->default(0);
            $table->decimal('retencion_fuente', 15, 2)->default(0);
            $table->boolean('pagada')->default(false);
            $table->boolean('visible')->default(true);
            $table->boolean('enviado')->default(false);
            $table->boolean('verificado')->default(false);
            $table->text('concepto')->nullable();
            $table->string('soporte')->nullable();
            // Fechas de flujo
            $table->date('fecha_liquidacion')->nullable();
            $table->timestamp('fecha_creacion')->nullable();
            $table->timestamp('fecha_aprobo')->nullable();
            $table->timestamp('fecha_contabilizacion')->nullable();
            $table->timestamp('fecha_pago_liq')->nullable();
            $table->timestamp('fecha_desaprobo')->nullable();
            $table->timestamp('ultima_modificacion')->nullable();
            // Corrección vacaciones
            $table->decimal('vac_correccion_error', 15, 2)->default(0);
            $table->date('vac_fecha_compensado')->nullable();
            // Contabilidad
            $table->string('tipo_nota', 20)->nullable();
            $table->string('nota', 100)->nullable();
            // Usuarios de flujo
            $table->foreignId('usuario_creacion_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('usuario_aprobo_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('usuario_contabilizo_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('usuario_pago_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('usuario_desaprobo_id')->nullable()->constrained('users')->nullOnDelete();
            // FKs
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('sub_nomina_id')->nullable()->constrained('sub_nominas')->nullOnDelete();
            $table->foreignId('contrato_asociado_id')->nullable()->constrained('contratos_asociado')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('contrato_empresa_id')->nullable()->constrained('contratos_empresa')->nullOnDelete();
            $table->foreignId('estado_id')->nullable()->constrained('liquidaciones_estados')->nullOnDelete();
            $table->foreignId('liquidacion_masiva_id')->nullable()->constrained('liquidaciones_masivas')->nullOnDelete();
            $table->foreignId('forma_pago_id')->nullable()->constrained('formas_pago')->nullOnDelete();
            $table->timestamps();

            $table->index(['asociado_id', 'empresa_cliente_id']);
        });

        // Vacaciones
        Schema::create('vacaciones', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_inicio');
            $table->date('fecha_final');
            $table->date('fecha_inicio_periodo')->nullable();
            $table->date('fecha_fin_periodo')->nullable();
            $table->integer('dias_vacaciones')->default(0);
            $table->integer('dias_totales')->default(0);
            $table->integer('dias_vacaciones_pendientes')->default(0);
            $table->integer('dias_nomina')->default(0);
            $table->decimal('compensacion_promedio', 15, 2)->default(0);
            $table->decimal('salario_cotizar', 15, 2)->default(0);
            $table->decimal('salud_empleado', 15, 2)->default(0);
            $table->decimal('salud_empresa', 15, 2)->default(0);
            $table->decimal('pension_empleado', 15, 2)->default(0);
            $table->decimal('pension_empresa', 15, 2)->default(0);
            $table->decimal('rete_fuente', 15, 2)->default(0);
            $table->decimal('base_383', 15, 2)->default(0);
            $table->decimal('base_384', 15, 2)->default(0);
            $table->decimal('total_deducciones', 15, 2)->default(0);
            $table->decimal('total_ingresos', 15, 2)->default(0);
            $table->decimal('total_neto', 15, 2)->default(0);
            $table->decimal('total_extralegal', 15, 2)->default(0);
            $table->decimal('total_legal', 15, 2)->default(0);
            $table->decimal('valor_gasto', 15, 2)->default(0);
            $table->decimal('valor_provision', 15, 2)->default(0);
            // Promedios
            $table->decimal('ultimo_sueldo', 15, 2)->default(0);
            $table->decimal('pro_sueldo', 15, 2)->default(0);
            $table->decimal('pro_recargo_nocturno', 15, 2)->default(0);
            $table->decimal('pro_horas_extras', 15, 2)->default(0);
            $table->decimal('pro_festivos_dominicales', 15, 2)->default(0);
            $table->decimal('pro_otros_salariales', 15, 2)->default(0);
            $table->decimal('pro_otros_no_salariales', 15, 2)->default(0);
            $table->decimal('pro_auxilio_transporte', 15, 2)->default(0);
            // Contabilidad
            $table->string('gasto', 30)->nullable();
            $table->string('provision', 30)->nullable();
            $table->string('tipo_nota', 20)->nullable();
            $table->string('nota', 100)->nullable();
            // Estado
            $table->boolean('aprobado')->default(false);
            $table->boolean('visible')->default(true);
            $table->boolean('pagado')->default(false);
            $table->boolean('compensado')->default(false);
            $table->boolean('labora_sabado')->default(false);
            $table->boolean('labora_domingo')->default(false);
            $table->boolean('seguridad_en_nomina')->default(false);
            $table->date('fecha_pago')->nullable();
            $table->timestamp('ultima_modificacion')->nullable();
            // FKs
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('contrato_empresa_id')->nullable()->constrained('contratos_empresa')->nullOnDelete();
            $table->foreignId('contrato_asociado_id')->nullable()->constrained('contratos_asociado')->nullOnDelete();
            $table->foreignId('liquidacion_id')->nullable()->constrained('liquidaciones')->nullOnDelete();
            $table->foreignId('forma_pago_id')->nullable()->constrained('formas_pago')->nullOnDelete();
            $table->timestamps();

            $table->index(['asociado_id', 'fecha_inicio']);
        });

        // Cesantías
        Schema::create('cesantias', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_inicio');
            $table->date('fecha_final');
            $table->date('fecha_inicio_contrato')->nullable();
            $table->decimal('compensacion_promedio', 15, 2)->default(0);
            $table->integer('total_dias')->default(0);
            $table->integer('dias_ausencias')->default(0);
            $table->integer('dias_pnr')->default(0);
            $table->integer('dias_suspension')->default(0);
            $table->decimal('correccion', 15, 2)->default(0);
            $table->decimal('total_ingresos', 15, 2)->default(0);
            $table->decimal('total_egresos', 15, 2)->default(0);
            $table->decimal('intereses', 15, 2)->default(0);
            $table->integer('dias_intereses')->default(0);
            $table->decimal('total_cesantias', 15, 2)->default(0);
            $table->decimal('total_neto', 15, 2)->default(0);
            // Promedios
            $table->decimal('ultimo_sueldo', 15, 2)->default(0);
            $table->decimal('pro_sueldo', 15, 2)->default(0);
            $table->decimal('pro_recargo_nocturno', 15, 2)->default(0);
            $table->decimal('pro_horas_extras', 15, 2)->default(0);
            $table->decimal('pro_festivos_dominicales', 15, 2)->default(0);
            $table->decimal('pro_otros_salariales', 15, 2)->default(0);
            $table->decimal('pro_otros_no_salariales', 15, 2)->default(0);
            $table->decimal('pro_auxilio_transporte', 15, 2)->default(0);
            // Estado
            $table->boolean('pagada')->default(false);
            $table->boolean('verificado')->default(false);
            $table->boolean('visible')->default(true);
            // FKs
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('periodo_cesantias_id')->nullable()->constrained('periodos_cesantias')->nullOnDelete();
            $table->foreignId('sub_nomina_id')->nullable()->constrained('sub_nominas')->nullOnDelete();
            $table->foreignId('contrato_asociado_id')->nullable()->constrained('contratos_asociado')->nullOnDelete();
            $table->foreignId('liquidacion_id')->nullable()->constrained('liquidaciones')->nullOnDelete();
            $table->foreignId('fondo_cesantias_id')->nullable()->constrained('fondos_cesantias')->nullOnDelete();
            $table->foreignId('forma_pago_id')->nullable()->constrained('formas_pago')->nullOnDelete();
            $table->timestamps();
        });

        // Prima de servicios
        Schema::create('primas', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_inicio');
            $table->date('fecha_final');
            $table->date('fecha_inicio_contrato')->nullable();
            $table->decimal('compensacion_promedio', 15, 2)->default(0);
            $table->decimal('total_neto', 15, 2)->default(0);
            $table->integer('dias_primas')->default(0);
            $table->integer('ausencias')->default(0);
            $table->integer('permiso_no_remunerado')->default(0);
            $table->integer('suspension')->default(0);
            $table->decimal('correccion', 15, 2)->default(0);
            $table->decimal('total_ingresos', 15, 2)->default(0);
            $table->decimal('total_egresos', 15, 2)->default(0);
            $table->decimal('otros_ingresos', 15, 2)->default(0);
            $table->decimal('recargos_horas_extras', 15, 2)->default(0);
            $table->decimal('aux_transporte', 15, 2)->default(0);
            $table->decimal('sueldo_base', 15, 2)->default(0);
            $table->decimal('total_extralegal', 15, 2)->default(0);
            $table->decimal('salud', 15, 2)->default(0);
            $table->decimal('pension', 15, 2)->default(0);
            $table->decimal('legal', 15, 2)->default(0);
            $table->decimal('retencion', 15, 2)->default(0);
            $table->decimal('base_retencion_383', 15, 2)->default(0);
            $table->decimal('base_retencion_384', 15, 2)->default(0);
            // Promedios
            $table->decimal('ultimo_sueldo', 15, 2)->default(0);
            $table->decimal('pro_sueldo', 15, 2)->default(0);
            $table->decimal('pro_recargo_nocturno', 15, 2)->default(0);
            $table->decimal('pro_horas_extras', 15, 2)->default(0);
            $table->decimal('pro_festivos_dominicales', 15, 2)->default(0);
            $table->decimal('pro_otros_salariales', 15, 2)->default(0);
            $table->decimal('pro_otros_no_salariales', 15, 2)->default(0);
            $table->decimal('pro_auxilio_transporte', 15, 2)->default(0);
            // Estado
            $table->boolean('pagada')->default(false);
            $table->boolean('verificado')->default(false);
            $table->boolean('visible')->default(true);
            $table->boolean('enviado')->default(false);
            // FKs
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('semestre_id')->nullable();
            $table->foreignId('sub_nomina_id')->nullable()->constrained('sub_nominas')->nullOnDelete();
            $table->foreignId('contrato_asociado_id')->nullable()->constrained('contratos_asociado')->nullOnDelete();
            $table->foreignId('liquidacion_id')->nullable()->constrained('liquidaciones')->nullOnDelete();
            $table->foreignId('forma_pago_id')->nullable()->constrained('formas_pago')->nullOnDelete();
            $table->timestamps();
        });

        // Egresos de prima (deducciones específicas)
        Schema::create('egresos_prima', function (Blueprint $table) {
            $table->id();
            $table->decimal('valor', 15, 2)->default(0);
            $table->string('descripcion')->nullable();
            $table->foreignId('prima_id')->constrained('primas')->cascadeOnDelete();
            $table->foreignId('tipo_egreso_id')->nullable()->constrained('tipos_egreso')->nullOnDelete();
            $table->timestamps();
        });

        // Horas extras y recargos (registro manual)
        Schema::create('horas_extras_recargos', function (Blueprint $table) {
            $table->id();
            $table->decimal('recargos_diurnos_festivos', 8, 2)->default(0);
            $table->decimal('recargos_nocturnos', 8, 2)->default(0);
            $table->decimal('recargos_nocturnos_festivos', 8, 2)->default(0);
            $table->decimal('horas_extras_diurnas', 8, 2)->default(0);
            $table->decimal('horas_extras_nocturnas', 8, 2)->default(0);
            $table->decimal('hora_extra_diurna_festiva', 8, 2)->default(0);
            $table->decimal('horas_extras_nocturnas_festivas', 8, 2)->default(0);
            $table->decimal('adicional_diurnos_festivos', 8, 2)->default(0);
            $table->decimal('ordinarias', 8, 2)->default(0);
            $table->integer('dias_presenciales')->default(0);
            $table->boolean('verificado')->default(false);
            $table->timestamp('fecha_creacion')->nullable();
            $table->date('fecha_realizadas')->nullable();
            // FKs
            $table->foreignId('contrato_asociado_id')->constrained('contratos_asociado')->cascadeOnDelete();
            $table->foreignId('sub_nomina_id')->nullable()->constrained('sub_nominas')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('sabana_submensual_id')->nullable()->constrained('sabanas_submensual')->nullOnDelete();
            $table->foreignId('perfil_contable_id')->nullable();
            $table->timestamps();
        });

        // Amortizaciones / Descuentos recurrentes
        Schema::create('amortizaciones', function (Blueprint $table) {
            $table->id();
            $table->date('fecha')->nullable();
            $table->text('descripcion')->nullable();
            $table->boolean('infinito')->default(false);
            $table->decimal('valor_total', 15, 2)->default(0);
            $table->decimal('valor_cuota', 15, 2)->default(0);
            $table->decimal('porcentaje', 8, 4)->default(0);
            $table->string('formula', 100)->nullable();
            $table->decimal('limite_salario_minimo', 8, 2)->default(0);
            $table->boolean('pagada')->default(false);
            $table->decimal('saldo', 15, 2)->default(0);
            $table->boolean('verificado')->default(false);
            $table->string('nombre', 150)->nullable();
            $table->string('nit', 20)->nullable();
            $table->string('tipo_cuenta_bancaria', 20)->nullable();
            $table->string('cuenta_deposito', 30)->nullable();
            // Embargos judiciales
            $table->string('radicado', 50)->nullable();
            $table->string('oficio', 100)->nullable();
            $table->string('obligacion', 100)->nullable();
            $table->string('juzgado', 150)->nullable();
            $table->string('juzgado_codigo', 20)->nullable();
            $table->string('motivo', 100)->nullable();
            $table->string('codigo_concepto', 20)->nullable();
            $table->string('numero_expediente', 50)->nullable();
            $table->string('nombre_demandante', 150)->nullable();
            $table->string('apellido_demandante', 150)->nullable();
            $table->string('numero_proceso', 50)->nullable();
            $table->string('tipo_doc_demandante', 10)->nullable();
            $table->string('dig_ver_demandante', 2)->nullable();
            $table->string('oficina_destino', 100)->nullable();
            // Seguros
            $table->string('aseguradora', 100)->nullable();
            $table->string('numero_poliza', 50)->nullable();
            // Intereses
            $table->decimal('porcentaje_intereses', 8, 4)->default(0);
            $table->boolean('intereses_automaticos')->default(false);
            // Firma digital
            $table->string('state_firma', 20)->nullable();
            $table->text('observation_firma')->nullable();
            $table->string('url_firma')->nullable();
            $table->string('hash', 100)->nullable();
            $table->string('url_whatsapp')->nullable();
            $table->string('soporte_file')->nullable();
            // Auditoría
            $table->timestamp('fecha_creacion')->nullable();
            $table->foreignId('usuario_creacion_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('ultima_modificacion')->nullable();
            $table->foreignId('usuario_ultima_modif_id')->nullable()->constrained('users')->nullOnDelete();
            // FKs
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('tipo_amortizacion_id')->nullable()->constrained('tipos_amortizacion')->nullOnDelete();
            $table->foreignId('tipo_egreso_id')->nullable()->constrained('tipos_egreso')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('contrato_empresa_id')->nullable()->constrained('contratos_empresa')->nullOnDelete();
            $table->foreignId('banco_deposito_id')->nullable()->constrained('bancos')->nullOnDelete();
            $table->string('tercero_contable', 50)->nullable();
            $table->timestamps();

            $table->index(['asociado_id', 'pagada']);
        });

        // Ingresos fijos
        Schema::create('ingresos_fijos', function (Blueprint $table) {
            $table->id();
            $table->decimal('valor_mensual', 15, 2)->default(0);
            $table->string('descripcion')->nullable();
            $table->boolean('infinito')->default(false);
            $table->date('fecha')->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->boolean('verificado')->default(false);
            $table->string('tipo_pago', 20)->nullable();
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('tipo_ingreso_id')->nullable()->constrained('tipos_ingreso')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('contrato_empresa_id')->nullable()->constrained('contratos_empresa')->nullOnDelete();
            $table->timestamps();
        });

        // Otros ingresos (por período)
        Schema::create('otros_ingresos', function (Blueprint $table) {
            $table->id();
            $table->decimal('valor', 15, 2)->default(0);
            $table->string('descripcion')->nullable();
            $table->boolean('pagado')->default(false);
            $table->boolean('verificado')->default(false);
            $table->boolean('ingreso_automatico')->default(false);
            $table->boolean('automatico')->default(false);
            $table->string('parametro', 50)->nullable();
            $table->foreignId('sub_nomina_id')->nullable()->constrained('sub_nominas')->nullOnDelete();
            $table->foreignId('contrato_asociado_id')->nullable()->constrained('contratos_asociado')->nullOnDelete();
            $table->foreignId('tipo_ingreso_id')->nullable()->constrained('tipos_ingreso')->nullOnDelete();
            $table->foreignId('ingreso_fijo_id')->nullable()->constrained('ingresos_fijos')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('sabana_submensual_id')->nullable()->constrained('sabanas_submensual')->nullOnDelete();
            $table->foreignId('liquidacion_id')->nullable()->constrained('liquidaciones')->nullOnDelete();
            $table->foreignId('archivo_excel_id')->nullable();
            $table->timestamps();
        });

        // Otros egresos (por período)
        Schema::create('otros_egresos', function (Blueprint $table) {
            $table->id();
            $table->decimal('valor', 15, 2)->default(0);
            $table->string('descripcion')->nullable();
            $table->boolean('verificado')->default(false);
            $table->boolean('automatico')->default(false);
            $table->string('parametro', 50)->nullable();
            $table->string('tipo_egreso_array', 100)->nullable();
            $table->foreignId('sub_nomina_id')->nullable()->constrained('sub_nominas')->nullOnDelete();
            $table->foreignId('contrato_asociado_id')->nullable()->constrained('contratos_asociado')->nullOnDelete();
            $table->foreignId('tipo_egreso_id')->nullable()->constrained('tipos_egreso')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('sabana_submensual_id')->nullable()->constrained('sabanas_submensual')->nullOnDelete();
            $table->foreignId('liquidacion_id')->nullable()->constrained('liquidaciones')->nullOnDelete();
            $table->foreignId('semestre_id')->nullable();
            $table->foreignId('cesantia_id')->nullable()->constrained('cesantias')->nullOnDelete();
            $table->foreignId('vacacion_id')->nullable()->constrained('vacaciones')->nullOnDelete();
            $table->foreignId('amortizacion_id')->nullable()->constrained('amortizaciones')->nullOnDelete();
            $table->foreignId('archivo_excel_id')->nullable();
            $table->timestamps();
        });

        // Prestaciones de servicios
        Schema::create('prestaciones_servicios', function (Blueprint $table) {
            $table->id();
            $table->decimal('valor', 15, 2)->default(0);
            $table->string('descripcion')->nullable();
            $table->boolean('verificado')->default(false);
            $table->string('soporte_digital')->nullable();
            $table->foreignId('contrato_asociado_id')->constrained('contratos_asociado')->cascadeOnDelete();
            $table->foreignId('tipo_retencion_id')->nullable()->constrained('tipos_retencion')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('contrato_empresa_id')->nullable()->constrained('contratos_empresa')->nullOnDelete();
            $table->foreignId('sub_nomina_id')->nullable()->constrained('sub_nominas')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestaciones_servicios');
        Schema::dropIfExists('otros_egresos');
        Schema::dropIfExists('otros_ingresos');
        Schema::dropIfExists('ingresos_fijos');
        Schema::dropIfExists('amortizaciones');
        Schema::dropIfExists('horas_extras_recargos');
        Schema::dropIfExists('egresos_prima');
        Schema::dropIfExists('primas');
        Schema::dropIfExists('cesantias');
        Schema::dropIfExists('vacaciones');
        Schema::dropIfExists('liquidaciones');
        Schema::dropIfExists('liquidaciones_masivas');
    }
};
