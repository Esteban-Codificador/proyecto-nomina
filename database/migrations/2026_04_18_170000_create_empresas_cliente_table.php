<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empresas_cliente', function (Blueprint $table) {
            $table->id();
            // Identificación
            $table->string('nombre', 150);
            $table->string('nombre_completo', 250)->nullable();
            $table->string('razon_social', 250)->nullable();
            $table->string('sigla', 20)->nullable();
            $table->string('nit', 20)->nullable()->index();
            $table->string('nit_empresa_cliente', 20)->nullable();
            $table->string('digito_verificacion', 2)->nullable();
            $table->string('representante', 150)->nullable();
            $table->string('representante_cliente', 150)->nullable();
            $table->string('codigo', 20)->nullable();
            $table->string('codigo_sucursal', 20)->nullable();
            $table->string('nombre_sucursal', 100)->nullable();
            $table->string('ciiu', 20)->nullable();

            // Contacto
            $table->string('direccion', 250)->nullable();
            $table->string('telefono', 30)->nullable();
            $table->string('fax', 30)->nullable();

            // Parámetros de nómina
            $table->string('centro_costos', 50)->nullable();
            $table->boolean('paga_sena')->default(true);
            $table->decimal('valor_sena', 8, 4)->default(0);
            $table->boolean('paga_icbf')->default(true);
            $table->decimal('valor_icbf', 8, 4)->default(0);
            $table->boolean('paga_caja')->default(true);
            $table->decimal('valor_caja', 8, 4)->default(0);
            $table->boolean('paga_cesantias')->default(true);
            $table->boolean('paga_prima')->default(true);
            $table->boolean('paga_vacaciones')->default(true);
            $table->boolean('paga_salud')->default(true);
            $table->decimal('valor_salud_empleado', 8, 4)->default(4);
            $table->decimal('valor_salud_empresa', 8, 4)->default(8.5);
            $table->boolean('paga_pension')->default(true);
            $table->decimal('valor_pension_empleado', 8, 4)->default(4);
            $table->decimal('valor_pension_empresa', 8, 4)->default(12);
            $table->boolean('paga_riesgos')->default(true);
            $table->boolean('paga_poliza')->default(false);
            $table->decimal('valor_poliza_empresa', 15, 2)->default(0);
            $table->boolean('exonerado')->default(false);
            $table->boolean('pago_aux_transporte')->default(true);
            $table->boolean('paga_dia_31')->default(false);

            // Prima extra
            $table->boolean('paga_prima_extra_servicio')->default(false);
            $table->decimal('porcentaje_prima_extra_servicio', 8, 4)->default(0);
            $table->boolean('paga_prima_extra_vacaciones')->default(false);
            $table->decimal('porcentaje_prima_extra_vacaciones', 8, 4)->default(0);

            // Contabilidad
            $table->string('tipo_comprobante', 20)->nullable();
            $table->string('codigo_comprobante', 20)->nullable();
            $table->string('numero_documento', 30)->nullable();
            $table->boolean('multiple_perfil_contable')->default(false);

            // Configuración
            $table->boolean('dotacion_mensual')->default(false);
            $table->boolean('check_subgerencia')->default(false);
            $table->boolean('state_zona_trabajador')->default(false);
            $table->integer('horas_jornada')->default(240);

            // Imágenes
            $table->string('logo_empresa')->nullable();
            $table->string('logo_empresa_cliente')->nullable();
            $table->string('firma_digital')->nullable();

            // FKs
            $table->foreignId('tipo_empresa_id')->nullable()->constrained('tipos_empresa')->nullOnDelete();
            $table->foreignId('departamento_id')->nullable()->constrained('departamentos')->nullOnDelete();
            $table->foreignId('ciudad_id')->nullable()->constrained('ciudades')->nullOnDelete();
            $table->foreignId('tipo_puc_id')->nullable()->constrained('tipos_puc')->nullOnDelete();
            $table->foreignId('arl_id')->nullable()->constrained('arls')->nullOnDelete();
            $table->foreignId('tipo_contrato_laboral_id')->nullable()->constrained('tipos_contrato_laboral')->nullOnDelete();
            $table->string('clase_aportante', 10)->nullable();
            $table->string('naturaleza_juridica', 10)->nullable();
            $table->string('tipo_aportante', 10)->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        // Agregar FK de users a empresas_cliente
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('empresa_cliente_id')->references('id')->on('empresas_cliente')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['empresa_cliente_id']);
        });
        Schema::dropIfExists('empresas_cliente');
    }
};
