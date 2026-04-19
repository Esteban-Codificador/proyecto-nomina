<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Expande tipos_empresa para funcionar como la entidad padre (Empresa/Asociación).
 *
 * En el legacy: sfet_tipoempresas era el nivel 1 de la jerarquía:
 *   Empresa (tipos_empresa) → Proyecto (empresas_cliente) → Contrato (contratos_empresa)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tipos_empresa', function (Blueprint $table) {
            $table->string('nit', 20)->nullable()->after('nombre');
            $table->string('digito_verificacion', 5)->nullable()->after('nit');
            $table->string('razon_social')->nullable()->after('digito_verificacion');
            $table->string('representante_legal', 150)->nullable()->after('razon_social');
            $table->string('direccion', 250)->nullable()->after('representante_legal');
            $table->string('telefono', 30)->nullable()->after('direccion');
            $table->string('programa_contable', 100)->nullable()->after('telefono');
            $table->boolean('activo')->default(true)->after('programa_contable');
        });
    }

    public function down(): void
    {
        Schema::table('tipos_empresa', function (Blueprint $table) {
            $table->dropColumn([
                'nit', 'digito_verificacion', 'razon_social', 'representante_legal',
                'direccion', 'telefono', 'programa_contable', 'activo',
            ]);
        });
    }
};
