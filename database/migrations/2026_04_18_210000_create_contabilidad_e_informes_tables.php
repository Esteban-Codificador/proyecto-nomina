<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Perfiles contables
        Schema::create('perfiles_contables', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('centro_costos', 50)->nullable();
            $table->string('sub_centro_costos', 50)->nullable();
            $table->foreignId('puc_id')->nullable()->constrained('puc')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->nullable()->constrained('empresas_cliente')->nullOnDelete();
            $table->timestamps();
        });

        // Distribución de gasto
        Schema::create('distribucion_gastos', function (Blueprint $table) {
            $table->id();
            $table->decimal('porcentaje', 8, 4)->default(0);
            $table->boolean('automatico')->default(false);
            $table->foreignId('perfil_contable_id')->constrained('perfiles_contables')->cascadeOnDelete();
            $table->foreignId('contrato_asociado_id')->constrained('contratos_asociado')->cascadeOnDelete();
            $table->timestamps();
        });

        // Programas contables
        Schema::create('programas_contables', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('ejecutable')->nullable();
            $table->timestamps();
        });

        // Motor de informes dinámicos
        Schema::create('informes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('tabla', 100);
            $table->string('primario', 100)->nullable();
            $table->text('adicionales')->nullable();
            $table->boolean('checkbox')->default(false);
            $table->string('checkbox_text', 100)->nullable();
            $table->foreignId('empresa_cliente_id')->nullable()->constrained('empresas_cliente')->nullOnDelete();
            $table->timestamps();
        });

        // Campos de informes
        Schema::create('informe_campos', function (Blueprint $table) {
            $table->id();
            $table->string('label', 100);
            $table->string('campo', 100);
            $table->string('alias', 100)->nullable();
            $table->boolean('filtrar')->default(false);
            $table->integer('orden')->default(0);
            $table->boolean('mostrar')->default(true);
            $table->foreignId('informe_id')->constrained('informes')->cascadeOnDelete();
            $table->timestamps();
        });

        // Condiciones de informes
        Schema::create('informe_condiciones', function (Blueprint $table) {
            $table->id();
            $table->string('campo', 100);
            $table->string('operacion', 20);
            $table->string('tipo', 20)->nullable();
            $table->string('valor')->nullable();
            $table->foreignId('informe_id')->constrained('informes')->cascadeOnDelete();
            $table->timestamps();
        });

        // Botones de informes
        Schema::create('informe_botones', function (Blueprint $table) {
            $table->id();
            $table->string('url');
            $table->string('label', 100);
            $table->string('icon', 50)->nullable();
            $table->string('variable_1', 100)->nullable();
            $table->string('variable_2', 100)->nullable();
            $table->string('variable_3', 100)->nullable();
            $table->foreignId('informe_id')->constrained('informes')->cascadeOnDelete();
            $table->timestamps();
        });

        // Joins de informes
        Schema::create('informe_joins', function (Blueprint $table) {
            $table->id();
            $table->text('texto');
            $table->foreignId('informe_id')->constrained('informes')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informe_joins');
        Schema::dropIfExists('informe_botones');
        Schema::dropIfExists('informe_condiciones');
        Schema::dropIfExists('informe_campos');
        Schema::dropIfExists('informes');
        Schema::dropIfExists('programas_contables');
        Schema::dropIfExists('distribucion_gastos');
        Schema::dropIfExists('perfiles_contables');
    }
};
