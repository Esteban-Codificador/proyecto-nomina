<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asociados', function (Blueprint $table) {
            $table->id();

            // === IDENTIFICACIÓN ===
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('documento', 20)->index();
            $table->foreignId('tipo_documento_id')->nullable()->constrained('tipos_documentos')->nullOnDelete();
            $table->date('fecha_expedicion')->nullable();
            $table->foreignId('departamento_expedicion_id')->nullable()->constrained('departamentos')->nullOnDelete();
            $table->foreignId('ciudad_expedicion_id')->nullable()->constrained('ciudades')->nullOnDelete();

            // === DATOS PERSONALES ===
            $table->date('fecha_nacimiento')->nullable();
            $table->foreignId('departamento_nacimiento_id')->nullable()->constrained('departamentos')->nullOnDelete();
            $table->foreignId('ciudad_nacimiento_id')->nullable()->constrained('ciudades')->nullOnDelete();
            $table->string('genero', 20)->nullable();
            $table->string('estado_civil', 30)->nullable();
            $table->string('nivel_escolar', 50)->nullable();
            $table->string('tipo_sangre', 10)->nullable();
            $table->string('origen_etnico', 50)->nullable();
            $table->string('tratamiento', 20)->nullable(); // Sr., Sra., Dr., etc.
            $table->string('foto')->nullable();
            $table->boolean('extranjero')->default(false);
            $table->string('ciudad_extranjero', 100)->nullable();
            $table->boolean('colombiano_exterior')->default(false);
            $table->boolean('discapacitado')->default(false);
            $table->boolean('madre_cabeza_familia')->default(false);
            $table->boolean('fumador')->default(false);
            $table->boolean('smartphone')->default(false);
            $table->text('alergias')->nullable();

            // === CONTACTO ===
            $table->string('direccion', 250)->nullable();
            $table->string('barrio', 100)->nullable();
            $table->foreignId('departamento_domicilio_id')->nullable()->constrained('departamentos')->nullOnDelete();
            $table->foreignId('ciudad_domicilio_id')->nullable()->constrained('ciudades')->nullOnDelete();
            $table->string('email', 150)->nullable();
            $table->string('telefono', 30)->nullable();
            $table->string('telefono_movil', 30)->nullable();
            $table->string('nombre_contacto_emergencia', 150)->nullable();
            $table->string('telefono_contacto_emergencia', 30)->nullable();

            // === EMPLEO ===
            $table->date('fecha_ingreso')->nullable();
            $table->string('sucursal', 100)->nullable();
            $table->foreignId('empresa_cliente_id')->constrained('empresas_cliente')->cascadeOnDelete();
            $table->foreignId('profesion_id')->nullable()->constrained('profesiones')->nullOnDelete();
            $table->string('tarjeta_profesional', 50)->nullable();
            $table->string('registro_secretaria_salud', 50)->nullable();
            $table->boolean('competencias_certificadas')->default(false);
            $table->string('codigo_ciiu', 20)->nullable();
            $table->string('tercero_contable', 50)->nullable();
            $table->string('id_huellero', 50)->nullable();

            // === UBICACIÓN LABORAL ===
            $table->foreignId('departamento_labora_id')->nullable()->constrained('departamentos')->nullOnDelete();
            $table->foreignId('ciudad_labora_id')->nullable()->constrained('ciudades')->nullOnDelete();
            $table->string('cta_ciudad_radica', 50)->nullable();

            // === SEGURIDAD SOCIAL ===
            $table->foreignId('eps_id')->nullable()->constrained('eps')->nullOnDelete();
            $table->foreignId('afp_id')->nullable()->constrained('afps')->nullOnDelete();
            $table->foreignId('arl_id')->nullable()->constrained('arls')->nullOnDelete();
            $table->foreignId('caja_compensacion_id')->nullable()->constrained('cajas_compensacion')->nullOnDelete();
            $table->foreignId('fondo_cesantias_id')->nullable()->constrained('afps')->nullOnDelete();
            $table->foreignId('fondo_pension_voluntario_id')->nullable()->constrained('afps')->nullOnDelete();
            $table->foreignId('tipo_pensionado_id')->nullable()->constrained('tipos_pensionado')->nullOnDelete();
            $table->boolean('pensionado')->default(false);
            $table->boolean('extranjero_no_pension')->default(false);

            // Fechas de afiliación
            $table->date('fecha_cfts')->nullable();
            $table->date('fecha_caja_compensacion')->nullable();
            $table->date('fecha_eps')->nullable();
            $table->date('fecha_pension')->nullable();
            $table->date('fecha_arl')->nullable();
            $table->date('fecha_examen')->nullable();

            // Salud
            $table->string('salud_prepagada', 100)->nullable();
            $table->string('salud_obligatorio', 100)->nullable();
            $table->boolean('salud_verificado')->default(false);
            $table->decimal('promedio_salud_anterior', 15, 2)->default(0);

            // === PARÁMETROS DE NÓMINA ===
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

            // === RETENCIÓN EN LA FUENTE ===
            $table->boolean('declarante')->default(false);
            $table->decimal('aporte_voluntario_pension', 15, 2)->default(0);
            $table->decimal('avp_valid_retencion', 15, 2)->default(0);
            $table->decimal('aporte_voluntario_afc', 15, 2)->default(0);
            $table->decimal('afc_valid_retencion', 15, 2)->default(0);
            $table->decimal('gastos_entierro', 15, 2)->default(0);
            $table->decimal('interes_vivienda', 15, 2)->default(0);
            $table->decimal('deduccion_por_dependientes', 15, 2)->default(0);
            $table->decimal('valor_ingreso_retencion', 15, 2)->default(0);
            $table->decimal('porcentaje_procedimiento_2', 8, 4)->default(0);
            $table->boolean('aplicar_procedimiento_2')->default(false);
            $table->date('fecha_limite_beneficios')->nullable();
            $table->decimal('deducibles', 15, 2)->default(0);
            $table->decimal('rentas_exentas', 15, 2)->default(0);
            $table->boolean('rete_soporte_digital')->default(false);

            // === INFORMACIÓN BANCARIA ===
            $table->string('tipo_cuenta_bancaria', 20)->nullable(); // ahorro, corriente
            $table->string('cuenta_bancaria', 30)->nullable();
            $table->foreignId('banco_id')->nullable()->constrained('bancos')->nullOnDelete();
            $table->foreignId('banco_transferencia_id')->nullable()->constrained('bancos')->nullOnDelete();
            $table->foreignId('afc_banco_id')->nullable()->constrained('bancos')->nullOnDelete();

            // === TALLAS (DOTACIÓN) ===
            $table->string('talla_pantalon', 10)->nullable();
            $table->string('talla_camisa', 10)->nullable();
            $table->string('talla_zapatos', 10)->nullable();

            // === VERIFICACIONES (CHECKLIST DOCUMENTOS) ===
            $table->boolean('check_formato_hv')->default(false);
            $table->boolean('check_titulo_profesional')->default(false);
            $table->boolean('check_tarjeta_profesional')->default(false);
            $table->boolean('check_cedula_150')->default(false);
            $table->boolean('check_cursos')->default(false);
            $table->boolean('check_experiencia_certificada')->default(false);
            $table->boolean('check_antecedentes_contraloria')->default(false);
            $table->boolean('check_antecedentes_procuraduria')->default(false);
            $table->boolean('check_carnet_vacunas')->default(false);
            $table->boolean('check_certificado_pension_salud')->default(false);
            $table->boolean('check_pasado_judicial')->default(false);
            $table->boolean('check_hv_cd')->default(false);
            $table->boolean('check_libreta_militar')->default(false);
            $table->boolean('check_carnet_pro_radiologia')->default(false);
            $table->boolean('check_certificado_social')->default(false);
            $table->boolean('check_estudios_calidad')->default(false);
            $table->boolean('check_curso_cadaveres')->default(false);
            $table->boolean('check_exp_ayu_quirur')->default(false);
            $table->boolean('check_hepatitis_b')->default(false);

            // === ESTADO ===
            $table->boolean('datos_llenos')->default(false);
            $table->boolean('verificado')->default(false);
            $table->boolean('parametros_heredados')->default(false);
            $table->foreignId('usuario_verificador_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('password')->nullable(); // password para zona del trabajador
            $table->string('hash_security', 100)->nullable();
            $table->timestamp('date_security')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Índices compuestos
            $table->index(['empresa_cliente_id', 'documento']);
            $table->index(['apellidos', 'nombres']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asociados');
    }
};
