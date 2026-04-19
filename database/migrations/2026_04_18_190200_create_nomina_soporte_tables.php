<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sábana mensual (consolidado mensual por trabajador)
        Schema::create('sabanas_mensual', function (Blueprint $table) {
            $table->id();
            // Misma estructura que sabanas_submensual pero consolidada al mes
            $table->string('cuenta', 30)->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_final')->nullable();
            $table->string('tipo_contrato', 30)->nullable();
            $table->string('tipo_contrato_laboral', 30)->nullable();
            $table->decimal('sueldo_base', 15, 2)->default(0);
            $table->boolean('salario_integral')->default(false);
            $table->decimal('compensacion_basica', 15, 2)->default(0);
            $table->decimal('salario_cotizar', 15, 2)->default(0);
            $table->integer('dias_trabajados')->default(0);
            $table->decimal('auxilio_transporte', 15, 2)->default(0);
            // Incapacidades, extras, recargos (mismos campos que sabana sub)
            $table->integer('dias_inca_100')->default(0);
            $table->decimal('precio_inca_100', 15, 2)->default(0);
            $table->integer('dias_inca_66')->default(0);
            $table->decimal('precio_inca_66', 15, 2)->default(0);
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
            $table->decimal('total_recargos_ordinarios', 15, 2)->default(0);
            $table->decimal('total_ingreso_extra', 15, 2)->default(0);
            // Novedades
            $table->integer('dias_maternidad')->default(0);
            $table->decimal('precio_maternidad', 15, 2)->default(0);
            $table->integer('dias_vacaciones')->default(0);
            $table->decimal('precio_vacaciones', 15, 2)->default(0);
            $table->integer('dias_luto')->default(0);
            $table->decimal('precio_luto', 15, 2)->default(0);
            $table->integer('dias_suspension')->default(0);
            $table->decimal('precio_suspension', 15, 2)->default(0);
            $table->integer('dias_paternidad')->default(0);
            $table->decimal('precio_paternidad', 15, 2)->default(0);
            $table->integer('dias_calamidad')->default(0);
            $table->decimal('precio_calamidad', 15, 2)->default(0);
            $table->integer('dias_permiso_no_remunerado')->default(0);
            $table->decimal('valor_permiso_no_remunerado', 15, 2)->default(0);
            $table->integer('dias_permiso_remunerado')->default(0);
            $table->decimal('valor_permiso_remunerado', 15, 2)->default(0);
            $table->integer('dias_inasistencia')->default(0);
            $table->decimal('valor_dias_inasistencia', 15, 2)->default(0);
            // Otros ingresos/egresos
            $table->decimal('otros_ingresos_salariales', 15, 2)->default(0);
            $table->decimal('otros_ingresos_no_salariales', 15, 2)->default(0);
            $table->decimal('otras_deducciones', 15, 2)->default(0);
            $table->integer('dias_salariales')->default(0);
            $table->integer('dias_no_salariales')->default(0);
            // Seguridad social
            $table->decimal('salud_empleado', 15, 2)->default(0);
            $table->decimal('salud_empresa', 15, 2)->default(0);
            $table->decimal('pension_empleado', 15, 2)->default(0);
            $table->decimal('pension_empresa', 15, 2)->default(0);
            $table->decimal('riesgos', 15, 2)->default(0);
            $table->string('nivel_riesgos', 10)->nullable();
            $table->decimal('fsp', 15, 2)->default(0);
            $table->decimal('fsp_solidaridad', 15, 2)->default(0);
            $table->decimal('fsp_subsistencia', 15, 2)->default(0);
            $table->decimal('aporte_voluntario_pension', 15, 2)->default(0);
            $table->decimal('aporte_voluntario_afc', 15, 2)->default(0);
            // Retención
            $table->decimal('rete_fuente', 15, 2)->default(0);
            $table->decimal('base_retencion_383', 15, 2)->default(0);
            $table->decimal('base_retencion_384', 15, 2)->default(0);
            $table->decimal('rf_gastos_entierro', 15, 2)->default(0);
            $table->decimal('rf_deduccion_dependientes', 15, 2)->default(0);
            $table->decimal('rf_interes_vivienda', 15, 2)->default(0);
            $table->decimal('rf_salud_prepagada', 15, 2)->default(0);
            $table->decimal('rf_promedio_salud_anterior', 15, 2)->default(0);
            $table->decimal('rf_base_renta_exenta', 15, 2)->default(0);
            $table->decimal('rf_renta_exenta_25', 15, 2)->default(0);
            $table->decimal('rf_base_para_retencion', 15, 2)->default(0);
            $table->decimal('rf_base_uvt', 15, 2)->default(0);
            // Totales
            $table->decimal('total_deducciones', 15, 2)->default(0);
            $table->decimal('total_ingresos', 15, 2)->default(0);
            $table->decimal('total_neto', 15, 2)->default(0);
            $table->decimal('total_egresos_prestacionales', 15, 2)->default(0);
            // Provisiones y PILA (mismos campos que sabana sub)
            $table->decimal('apro_prima', 15, 2)->default(0);
            $table->decimal('apro_vacaciones', 15, 2)->default(0);
            $table->decimal('apro_cesantias', 15, 2)->default(0);
            $table->decimal('apro_intereses_cesantias', 15, 2)->default(0);
            $table->decimal('ibc_prima', 15, 2)->default(0);
            $table->decimal('ibc_vacaciones', 15, 2)->default(0);
            $table->decimal('ibc_cesantias', 15, 2)->default(0);
            // Prestaciones anticipadas
            $table->decimal('prestaciones_anticipadas', 15, 2)->default(0);
            $table->decimal('anticipada_prima', 15, 2)->default(0);
            $table->decimal('anticipada_vacaciones', 15, 2)->default(0);
            // PILA
            $table->decimal('pila_valor_pension_obligatoria', 15, 2)->default(0);
            $table->decimal('pila_pension_total_cotizacion', 15, 2)->default(0);
            $table->decimal('pila_valor_salud_obligatoria', 15, 2)->default(0);
            $table->decimal('pila_adicional_salud_empresa', 15, 2)->default(0);
            $table->decimal('pila_adicional_pension_empresa', 15, 2)->default(0);
            $table->integer('pila_dias_sln')->default(0);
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
            $table->integer('pila_sln_pension')->default(0);
            $table->integer('pila_sln_salud')->default(0);
            $table->decimal('pila_sln_salud_ibc', 15, 2)->default(0);
            // EPS/ARP
            $table->integer('eps_primeros_dias')->default(0);
            $table->integer('eps_siguientes_dias')->default(0);
            $table->integer('arp_primeros_dias')->default(0);
            $table->integer('arp_siguientes_dias')->default(0);
            $table->decimal('eps_costo_eps', 15, 2)->default(0);
            $table->decimal('eps_costo_epa', 15, 2)->default(0);
            $table->decimal('arp_costo_arp', 15, 2)->default(0);
            $table->decimal('arp_costo_epa', 15, 2)->default(0);
            // FKs
            $table->foreignId('contrato_asociado_id')->nullable()->constrained('contratos_asociado')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('nomina_mes_id')->nullable()->constrained('nominas_mes')->nullOnDelete();
            $table->timestamps();

            $table->index(['empresa_cliente_id', 'fecha_inicio']);
        });

        // Totales submensual (resumen por período)
        Schema::create('totales_submensual', function (Blueprint $table) {
            $table->id();
            $table->integer('mes')->default(0);
            $table->integer('sub_mes')->default(0);
            $table->boolean('verificado')->default(false);
            $table->timestamp('fecha_creacion_total')->nullable();
            // Replica los campos totalizados de sabanas_submensual
            $table->decimal('sueldo_base', 15, 2)->default(0);
            $table->boolean('salario_integral')->default(false);
            $table->decimal('compensacion_basica', 15, 2)->default(0);
            $table->decimal('auxilio_transporte', 15, 2)->default(0);
            $table->decimal('total_ingresos', 15, 2)->default(0);
            $table->decimal('total_deducciones', 15, 2)->default(0);
            $table->decimal('total_neto', 15, 2)->default(0);
            $table->decimal('salud_empleado', 15, 2)->default(0);
            $table->decimal('pension_empleado', 15, 2)->default(0);
            $table->decimal('fsp', 15, 2)->default(0);
            $table->decimal('rete_fuente', 15, 2)->default(0);
            $table->decimal('base_retencion_383', 15, 2)->default(0);
            $table->decimal('base_retencion_384', 15, 2)->default(0);
            $table->decimal('salario_cotizar', 15, 2)->default(0);
            $table->decimal('riesgos', 15, 2)->default(0);
            $table->decimal('salud_empresa', 15, 2)->default(0);
            $table->decimal('pension_empresa', 15, 2)->default(0);
            $table->decimal('caja', 15, 2)->default(0);
            $table->decimal('sena', 15, 2)->default(0);
            $table->decimal('icbf', 15, 2)->default(0);
            $table->decimal('apro_cesantias', 15, 2)->default(0);
            $table->decimal('apro_prima', 15, 2)->default(0);
            $table->decimal('apro_vacaciones', 15, 2)->default(0);
            $table->decimal('apro_intereses_cesantias', 15, 2)->default(0);
            $table->decimal('ibc_prima', 15, 2)->default(0);
            $table->decimal('ibc_vacaciones', 15, 2)->default(0);
            $table->decimal('ibc_cesantias', 15, 2)->default(0);
            $table->boolean('pila_retiro')->default(false);
            $table->decimal('aporte_voluntario_pension', 15, 2)->default(0);
            $table->decimal('aporte_voluntario_afc', 15, 2)->default(0);
            // FKs
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('contrato_empresa_id')->nullable()->constrained('contratos_empresa')->nullOnDelete();
            $table->timestamps();
        });

        // Certificados laborales
        Schema::create('certificados_laborales', function (Blueprint $table) {
            $table->id();
            $table->string('archivo')->nullable();
            $table->boolean('aprobado')->default(false);
            $table->date('fecha_peticion')->nullable();
            $table->date('fecha_aprobacion')->nullable();
            $table->text('motivo')->nullable();
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('contrato_empresa_id')->nullable()->constrained('contratos_empresa')->nullOnDelete();
            $table->timestamps();
        });

        // Certificados de ingresos y retención
        Schema::create('certificados_ingresos_retencion', function (Blueprint $table) {
            $table->id();
            $table->string('archivo')->nullable();
            $table->boolean('aprobado')->default(false);
            $table->date('fecha_peticion')->nullable();
            $table->date('fecha_aprobacion')->nullable();
            $table->integer('anio')->nullable();
            $table->text('motivo')->nullable();
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->timestamps();
        });

        // Envío de correos (desprendibles, etc.)
        Schema::create('envio_correo', function (Blueprint $table) {
            $table->id();
            $table->string('email', 150)->nullable();
            $table->text('respuesta')->nullable();
            $table->string('estado', 20)->default('pendiente');
            $table->timestamp('fecha')->nullable();
            $table->timestamp('api_fecha')->nullable();
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('sub_nomina_id')->nullable()->constrained('sub_nominas')->nullOnDelete();
            $table->foreignId('prima_id')->nullable()->constrained('primas')->nullOnDelete();
            $table->foreignId('liquidacion_id')->nullable()->constrained('liquidaciones')->nullOnDelete();
            $table->foreignId('liquidacion_masiva_id')->nullable()->constrained('liquidaciones_masivas')->nullOnDelete();
            $table->foreignId('sabana_submensual_id')->nullable()->constrained('sabanas_submensual')->nullOnDelete();
            $table->timestamps();
        });

        // Soportes de nómina
        Schema::create('soportes_nomina', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('archivo');
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('nomina_mes_id')->constrained('nominas_mes')->cascadeOnDelete();
            $table->timestamps();
        });

        // UPC adicional
        Schema::create('upc_adicional', function (Blueprint $table) {
            $table->id();
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('documento', 20)->nullable();
            $table->string('parentesco', 50)->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('soporte')->nullable();
            $table->date('fecha_inicial')->nullable();
            $table->boolean('infinito')->default(false);
            $table->date('fecha_terminacion')->nullable();
            $table->decimal('limite_salario_minimo', 8, 2)->default(0);
            $table->boolean('verificado')->default(false);
            $table->decimal('valor', 15, 2)->default(0);
            $table->string('genero', 10)->nullable();
            $table->string('zona', 20)->nullable();
            $table->string('tipo_documento', 10)->nullable();
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('contrato_empresa_id')->nullable()->constrained('contratos_empresa')->nullOnDelete();
            $table->timestamps();
        });

        // UPC en sábana
        Schema::create('upc_sabana', function (Blueprint $table) {
            $table->id();
            $table->decimal('valor', 15, 2)->default(0);
            $table->foreignId('sabana_submensual_id')->constrained('sabanas_submensual')->cascadeOnDelete();
            $table->foreignId('upc_adicional_id')->constrained('upc_adicional')->cascadeOnDelete();
            $table->timestamps();
        });

        // Traslados de administradora
        Schema::create('traslados_administradora', function (Blueprint $table) {
            $table->id();
            $table->timestamp('fecha_creacion')->nullable();
            $table->date('fecha_traslado')->nullable();
            $table->string('tipo_traslado', 20)->nullable(); // eps, afp
            $table->boolean('realizado')->default(false);
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('contrato_empresa_id')->nullable()->constrained('contratos_empresa')->nullOnDelete();
            $table->foreignId('eps_id')->nullable()->constrained('eps')->nullOnDelete();
            $table->foreignId('afp_id')->nullable()->constrained('afps')->nullOnDelete();
            $table->timestamps();
        });

        // Migración de vacaciones (importación histórica)
        Schema::create('migracion_vacaciones', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_final')->nullable();
            $table->integer('dias_totales')->default(0);
            $table->integer('dias_de_nomina')->default(0);
            $table->decimal('salario_variable', 15, 2)->default(0);
            $table->decimal('salario_fijo', 15, 2)->default(0);
            $table->foreignId('asociado_id')->constrained('asociados')->cascadeOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('contrato_empresa_id')->nullable()->constrained('contratos_empresa')->nullOnDelete();
            $table->timestamps();
        });

        // Importación Excel de ingresos y egresos
        Schema::create('excel_ingresos_egresos', function (Blueprint $table) {
            $table->id();
            $table->boolean('verificado')->default(false);
            $table->string('descripcion')->nullable();
            $table->string('archivo');
            $table->text('observaciones')->nullable();
            $table->text('errores')->nullable();
            $table->string('tipo', 20)->nullable(); // ingreso, egreso
            $table->foreignId('sub_nomina_id')->nullable()->constrained('sub_nominas')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('excel_ingresos_egresos');
        Schema::dropIfExists('migracion_vacaciones');
        Schema::dropIfExists('traslados_administradora');
        Schema::dropIfExists('upc_sabana');
        Schema::dropIfExists('upc_adicional');
        Schema::dropIfExists('soportes_nomina');
        Schema::dropIfExists('envio_correo');
        Schema::dropIfExists('certificados_ingresos_retencion');
        Schema::dropIfExists('certificados_laborales');
        Schema::dropIfExists('totales_submensual');
        Schema::dropIfExists('sabanas_mensual');
    }
};
