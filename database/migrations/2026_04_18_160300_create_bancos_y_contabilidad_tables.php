<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bancos
        Schema::create('bancos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('codigo_banco', 20)->nullable()->index();
            $table->string('codigo_sudameris', 20)->nullable();
            $table->string('codigo_interno', 20)->nullable();
            $table->string('codigo_davivienda', 20)->nullable();
            $table->string('codigo_bancolombia', 20)->nullable();
            $table->string('codigo_caja_social', 20)->nullable();
            $table->string('codigo_caudata', 20)->nullable();
            $table->string('codigo_ftech', 20)->nullable();
            $table->foreignId('puc_id')->nullable()->constrained('puc')->nullOnDelete();
            $table->timestamps();
        });

        // Clasificación de terceros contables
        Schema::create('terceros_contables_clasificacion', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // Terceros contables
        Schema::create('terceros_contables', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('nit', 20)->nullable()->index();
            $table->foreignId('clasificacion_id')->nullable()->constrained('terceros_contables_clasificacion')->nullOnDelete();
            $table->timestamps();
        });

        // Formas de pago
        Schema::create('formas_pago', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('cuenta', 30)->nullable();
            $table->foreignId('puc_id')->nullable()->constrained('puc')->nullOnDelete();
            $table->timestamps();
        });

        // Tipos de retención
        Schema::create('tipos_retencion', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->decimal('porcentaje', 8, 4)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipos_retencion');
        Schema::dropIfExists('formas_pago');
        Schema::dropIfExists('terceros_contables');
        Schema::dropIfExists('terceros_contables_clasificacion');
        Schema::dropIfExists('bancos');
    }
};
