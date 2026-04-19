<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fondos de cesantías (catálogo)
        Schema::create('fondos_cesantias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('nit', 20)->nullable();
            $table->string('digito_verificacion', 2)->nullable();
            $table->string('tercero_contable', 50)->nullable();
            $table->string('codigo_ftech', 20)->nullable();
            $table->string('codigo_pila', 20)->nullable();
            $table->timestamps();
        });

        // Estados de liquidación
        Schema::create('liquidaciones_estados', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // Formato de desprendible de pago
        Schema::create('formatos_desprendible', function (Blueprint $table) {
            $table->id();
            $table->text('formato')->nullable();
            $table->timestamps();
        });

        // Nómina mes (encabezado de período)
        Schema::create('nominas_mes', function (Blueprint $table) {
            $table->id();
            $table->integer('anio');
            $table->integer('mes');
            $table->integer('secuencia')->default(1);
            $table->string('numero_radicacion', 50)->nullable();
            $table->date('fecha_pago')->nullable();
            $table->string('codigo_operador', 20)->nullable();
            $table->string('codigo_periodo', 20)->nullable();
            $table->boolean('pila_pagada')->default(false);
            // Vacaciones del período
            $table->string('vac_numero_documento', 30)->nullable();
            $table->string('vac_tipo_nota', 20)->nullable();
            $table->string('vac_nota', 100)->nullable();
            $table->string('vac_tipo_comprobante', 20)->nullable();
            $table->string('vac_codigo_comprobante', 20)->nullable();
            $table->date('vac_fecha_pago')->nullable();
            // FKs
            $table->foreignId('contrato_empresa_id')->nullable()->constrained('contratos_empresa')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('vac_forma_pago_id')->nullable()->constrained('formas_pago')->nullOnDelete();
            $table->timestamps();

            $table->index(['empresa_cliente_id', 'anio', 'mes']);
        });

        // Historial de nómina mes
        Schema::create('nominas_mes_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nomina_mes_id')->constrained('nominas_mes')->cascadeOnDelete();
            $table->string('action', 30);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('data')->nullable();
            $table->timestamps();
        });

        // Períodos de cesantías
        Schema::create('periodos_cesantias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->date('fecha_inicio');
            $table->date('fecha_final');
            $table->boolean('verificado')->default(false);
            $table->boolean('visible')->default(true);
            $table->boolean('consignada_en_fondo')->default(false);
            $table->date('fecha_pago')->nullable();
            // Contabilidad
            $table->string('numero_documento', 30)->nullable();
            $table->string('tipo_nota', 20)->nullable();
            $table->string('nota', 100)->nullable();
            $table->string('tipo_comprobante', 20)->nullable();
            $table->string('codigo_comprobante', 20)->nullable();
            // FKs
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('contrato_empresa_id')->nullable()->constrained('contratos_empresa')->nullOnDelete();
            $table->foreignId('forma_pago_id')->nullable()->constrained('formas_pago')->nullOnDelete();
            $table->timestamps();
        });

        // Sub-nómina (quincena / período de pago)
        Schema::create('sub_nominas', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_inicial');
            $table->date('fecha_final');
            $table->integer('dias_nomina')->default(0);
            $table->integer('dias_del_mes')->default(0);
            $table->decimal('proporcion_mes', 8, 4)->default(0);
            $table->integer('limite_horas_extra')->default(0);
            $table->integer('mes')->default(0);
            // Recargos
            $table->date('fecha_inicial_recargo')->nullable();
            $table->date('fecha_final_recargo')->nullable();
            // Contabilidad
            $table->string('tipo_comprobante', 20)->nullable();
            $table->string('codigo_comprobante', 20)->nullable();
            $table->string('numero_documento', 30)->nullable();
            $table->string('cuenta_bancaria', 30)->nullable();
            $table->string('cuenta_por_pagar', 30)->nullable();
            // Códigos contables
            $table->string('cod_causacion', 20)->nullable();
            $table->string('cod_provisiones', 20)->nullable();
            $table->string('cod_parafiscales', 20)->nullable();
            $table->string('cod_seguridad_social', 20)->nullable();
            $table->string('cod_egreso_sueldos', 20)->nullable();
            $table->string('cod_egreso_ss', 20)->nullable();
            // Notas contables
            $table->string('causacion_tipo_nota', 20)->nullable();
            $table->string('causacion_nota', 100)->nullable();
            $table->string('provision_tipo_nota', 20)->nullable();
            $table->string('provision_nota', 100)->nullable();
            $table->string('seguridad_social_tipo_nota', 20)->nullable();
            $table->string('seguridad_social_nota', 100)->nullable();
            $table->string('parafiscales_tipo_nota', 20)->nullable();
            $table->string('parafiscales_nota', 100)->nullable();
            $table->string('pila_tipo_nota', 20)->nullable();
            $table->string('pila_nota', 100)->nullable();
            $table->string('egreso_tipo_nota', 20)->nullable();
            $table->string('egreso_nota', 100)->nullable();
            // IDs de contabilización
            $table->unsignedBigInteger('id_causacion')->nullable();
            $table->unsignedBigInteger('id_egreso_nomina')->nullable();
            $table->unsignedBigInteger('id_egreso_pila')->nullable();
            // Estado
            $table->boolean('verificado')->default(false);
            $table->boolean('tirilla_visible')->default(true);
            $table->boolean('enviado')->default(false);
            $table->boolean('adicional')->default(false);
            $table->boolean('obligado_procesar')->default(false);
            $table->boolean('importado')->default(false);
            $table->boolean('cont_incluir_liquidaciones')->default(false);
            $table->boolean('cont_incluir_vacaciones')->default(false);
            $table->date('fecha_pago')->nullable();
            $table->integer('consecutivo_del_dia')->default(0);
            $table->string('cne_archivo')->nullable();
            // FKs
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('forma_pago_id')->nullable()->constrained('formas_pago')->nullOnDelete();
            $table->foreignId('forma_pago_pila_id')->nullable()->constrained('formas_pago')->nullOnDelete();
            $table->foreignId('semestre_id')->nullable();
            $table->foreignId('periodo_cesantias_id')->nullable()->constrained('periodos_cesantias')->nullOnDelete();
            $table->timestamps();

            $table->index(['empresa_cliente_id', 'fecha_inicial']);
        });

        // Sábana submensual (detalle de nómina por trabajador por quincena)
        Schema::create('sabanas_submensual', function (Blueprint $table) {
            $table->id();
            // Datos base
            $table->string('cuenta', 30)->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_final')->nullable();
            $table->decimal('sueldo_base', 15, 2)->default(0);
            $table->boolean('salario_integral')->default(false);
            $table->decimal('compensacion_basica', 15, 2)->default(0);
            $table->decimal('salario_cotizar', 15, 2)->default(0);
            $table->integer('dias_trabajados')->default(0);
            $table->integer('dias_laborales')->default(0);
            $table->decimal('porcentaje_dias_trabajados', 8, 4)->default(0);
            $table->decimal('porcentaje_dias_laborales', 8, 4)->default(0);
            $table->integer('dia_inicial')->default(0);
            $table->integer('dia_final')->default(0);
            // Auxilio transporte
            $table->decimal('auxilio_transporte', 15, 2)->default(0);
            // Incapacidades
            $table->integer('dias_inca_100')->default(0);
            $table->decimal('precio_inca_100', 15, 2)->default(0);
            $table->integer('dias_inca_66')->default(0);
            $table->decimal('precio_inca_66', 15, 2)->default(0);
            // Horas extras y recargos
            $table->decimal('total_hora_extra_diurna', 8, 2)->default(0);
            $table->decimal('precio_hora_extra_diurna', 15, 2)->default(0);
            $table->decimal('total_hora_extra_nocturna', 8, 2)->default(0);
            $table->decimal('precio_hora_extra_nocturna', 15, 2)->default(0);
            $table->decimal('total_hora_extra_diurna_festiva', 8, 2)->default(0);
            $table->decimal('precio_hora_extra_diurna_festiva', 15, 2)->default(0);
            $table->decimal('total_hora_extra_nocturna_festiva', 8, 2)->default(0);
            $table->decimal('precio_hora_extra_nocturna_festiva', 15, 2)->default(0);
            $table->decimal('total_hora_recargo_nocturno', 8, 2)->default(0);
            $table->decimal('precio_hora_recargo_nocturno', 15, 2)->default(0);
            $table->decimal('total_hora_recargo_nocturno_festivo', 8, 2)->default(0);
            $table->decimal('precio_hora_recargo_nocturno_festivo', 15, 2)->default(0);
            $table->decimal('total_hora_recargo_diurna_festivo', 8, 2)->default(0);
            $table->decimal('precio_hora_recargo_diurna_festivo', 15, 2)->default(0);
            $table->decimal('total_trabajo_dominical_diurno', 8, 2)->default(0);
            $table->decimal('precio_trabajo_dominical_diurno', 15, 2)->default(0);
            $table->decimal('total_trabajo_dominical_nocturno', 8, 2)->default(0);
            $table->decimal('precio_trabajo_dominical_nocturno', 15, 2)->default(0);
            $table->decimal('total_horas', 8, 2)->default(0);
            $table->decimal('total_recargos_ordinarios', 15, 2)->default(0);
            $table->decimal('total_ingreso_extra', 15, 2)->default(0);
            $table->integer('limite_hora_extra')->default(0);
            // Novedades
            $table->integer('dias_maternidad')->default(0);
            $table->decimal('precio_maternidad', 15, 2)->default(0);
            $table->integer('dias_paternidad')->default(0);
            $table->decimal('precio_paternidad', 15, 2)->default(0);
            $table->integer('dias_vacaciones')->default(0);
            $table->decimal('precio_vacaciones', 15, 2)->default(0);
            $table->integer('dias_luto')->default(0);
            $table->decimal('precio_luto', 15, 2)->default(0);
            $table->integer('dias_suspension')->default(0);
            $table->decimal('precio_suspension', 15, 2)->default(0);
            $table->integer('dias_calamidad')->default(0);
            $table->decimal('precio_calamidad', 15, 2)->default(0);
            $table->integer('dias_permiso_no_remunerado')->default(0);
            $table->integer('dias_permiso_remunerado')->default(0);
            $table->decimal('valor_permiso_remunerado', 15, 2)->default(0);
            $table->integer('dias_inasistencia')->default(0);
            $table->decimal('deduccion_inasistencia', 15, 2)->default(0);
            // Otros ingresos/egresos
            $table->decimal('otros_ingresos_no_salariales', 15, 2)->default(0);
            $table->decimal('otros_ingresos_salariales', 15, 2)->default(0);
            $table->decimal('ingresos_salariales_anticipados', 15, 2)->default(0);
            $table->decimal('ingresos_no_salariales_anticipados', 15, 2)->default(0);
            $table->decimal('otras_deducciones', 15, 2)->default(0);
            $table->integer('dias_salariales')->default(0);
            $table->integer('dias_no_salariales')->default(0);
            // Seguridad social
            $table->boolean('paga_sena')->default(true);
            $table->boolean('paga_icbf')->default(true);
            $table->boolean('paga_caja')->default(true);
            $table->boolean('paga_cesantias')->default(true);
            $table->boolean('paga_prima')->default(true);
            $table->boolean('paga_vacaciones')->default(true);
            $table->decimal('salud_empleado', 15, 2)->default(0);
            $table->decimal('salud_empresa', 15, 2)->default(0);
            $table->decimal('fsp_empresa', 15, 2)->default(0);
            $table->decimal('pension_empleado', 15, 2)->default(0);
            $table->decimal('pension_empresa', 15, 2)->default(0);
            $table->decimal('riesgos', 15, 2)->default(0);
            $table->string('nivel_riesgos', 10)->nullable();
            $table->decimal('aporte_voluntario_pension', 15, 2)->default(0);
            $table->decimal('aporte_voluntario_afc', 15, 2)->default(0);
            $table->decimal('fsp_solidaridad', 15, 2)->default(0);
            $table->decimal('fsp_subsistencia', 15, 2)->default(0);
            // Retención en la fuente
            $table->decimal('rete_fuente', 15, 2)->default(0);
            $table->decimal('base_retencion_383', 15, 2)->default(0);
            $table->decimal('base_retencion_384', 15, 2)->default(0);
            $table->decimal('rf_gastos_entierro', 15, 2)->default(0);
            $table->decimal('rf_deduccion_dependientes', 15, 2)->default(0);
            // Totales
            $table->decimal('total_deducciones', 15, 2)->default(0);
            $table->decimal('total_ingresos', 15, 2)->default(0);
            $table->decimal('total_neto', 15, 2)->default(0);
            $table->decimal('total_egresos_prestacionales', 15, 2)->default(0);
            // Provisiones
            $table->decimal('apro_prima', 15, 2)->default(0);
            $table->decimal('apro_vacaciones', 15, 2)->default(0);
            $table->decimal('apro_cesantias', 15, 2)->default(0);
            $table->decimal('apro_intereses_cesantias', 15, 2)->default(0);
            $table->decimal('ibc_prima', 15, 2)->default(0);
            $table->decimal('ibc_vacaciones', 15, 2)->default(0);
            $table->decimal('ibc_cesantias', 15, 2)->default(0);
            // PILA
            $table->decimal('pila_adicional_salud_empresa', 15, 2)->default(0);
            $table->decimal('pila_adicional_pension_empresa', 15, 2)->default(0);
            $table->integer('pila_dias_sln')->default(0);
            $table->integer('pila_sln_pension')->default(0);
            $table->integer('pila_sln_salud')->default(0);
            $table->decimal('pila_sln_salud_ibc', 15, 2)->default(0);
            $table->boolean('pila_ingreso')->default(false);
            $table->boolean('pila_retiro')->default(false);
            $table->decimal('pila_sueldo_base', 15, 2)->default(0);
            $table->decimal('pila_total_ingresos_salariales', 15, 2)->default(0);
            $table->integer('pila_dias_pension')->default(0);
            $table->integer('pila_dias_salud')->default(0);
            $table->integer('pila_dias_riesgos')->default(0);
            $table->integer('pila_dias_caja')->default(0);
            $table->decimal('pila_ibc_pension', 15, 2)->default(0);
            $table->decimal('pila_ibc_salud', 15, 2)->default(0);
            $table->decimal('pila_ibc_riesgos', 15, 2)->default(0);
            $table->decimal('pila_ibc_caja', 15, 2)->default(0);
            $table->decimal('pila_tde', 15, 2)->default(0);
            $table->decimal('pila_tae', 15, 2)->default(0);
            $table->decimal('pila_tdp', 15, 2)->default(0);
            $table->decimal('pila_tap', 15, 2)->default(0);
            $table->decimal('pila_vsp', 15, 2)->default(0);
            $table->decimal('pila_vst', 15, 2)->default(0);
            $table->decimal('pila_sln', 15, 2)->default(0);
            $table->decimal('pila_ige', 15, 2)->default(0);
            $table->decimal('pila_lma', 15, 2)->default(0);
            $table->decimal('pila_vac', 15, 2)->default(0);
            $table->decimal('pila_avp', 15, 2)->default(0);
            $table->decimal('pila_irp', 15, 2)->default(0);
            // EPS/ARP primeros y siguientes días
            $table->integer('eps_primeros_dias')->default(0);
            $table->integer('eps_siguientes_dias')->default(0);
            $table->integer('arp_primeros_dias')->default(0);
            $table->integer('arp_siguientes_dias')->default(0);
            $table->decimal('eps_costo_eps', 15, 2)->default(0);
            $table->decimal('eps_costo_epa', 15, 2)->default(0);
            $table->decimal('arp_costo_arp', 15, 2)->default(0);
            $table->decimal('arp_costo_epa', 15, 2)->default(0);
            // Estado
            $table->boolean('aprobado')->default(false);
            $table->boolean('verificado')->default(false);
            $table->boolean('verificado_individual')->default(false);
            // FKs (se vincula a sub_nomina y contrato)
            $table->foreignId('sub_nomina_id')->nullable()->constrained('sub_nominas')->nullOnDelete();
            $table->foreignId('contrato_asociado_id')->nullable()->constrained('contratos_asociado')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['sub_nomina_id', 'contrato_asociado_id']);
            $table->index(['empresa_cliente_id', 'fecha_inicio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sabanas_submensual');
        Schema::dropIfExists('sub_nominas');
        Schema::dropIfExists('periodos_cesantias');
        Schema::dropIfExists('nominas_mes_history');
        Schema::dropIfExists('nominas_mes');
        Schema::dropIfExists('formatos_desprendible');
        Schema::dropIfExists('liquidaciones_estados');
        Schema::dropIfExists('fondos_cesantias');
    }
};
