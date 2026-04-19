<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // AFP - Fondos de Pensión
        Schema::create('afps', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('codigo_pila', 10)->nullable()->index();
            $table->string('nit', 20)->nullable();
            $table->string('digito_verificacion', 2)->nullable();
            $table->string('tercero_contable', 50)->nullable();
            $table->string('codigo_ftech', 20)->nullable();
            $table->foreignId('puc_id')->nullable()->constrained('puc')->nullOnDelete();
            $table->timestamps();
        });

        // EPS - Entidades Promotoras de Salud
        Schema::create('eps', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('codigo_pila', 10)->nullable()->index();
            $table->string('nit', 20)->nullable();
            $table->string('digito_verificacion', 2)->nullable();
            $table->string('tercero_contable', 50)->nullable();
            $table->string('codigo_ftech', 20)->nullable();
            $table->foreignId('puc_id')->nullable()->constrained('puc')->nullOnDelete();
            $table->timestamps();
        });

        // ARP/ARL - Administradoras de Riesgos Laborales
        Schema::create('arls', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('codigo_pila', 10)->nullable()->index();
            $table->string('nit', 20)->nullable();
            $table->string('digito_verificacion', 2)->nullable();
            $table->string('tercero_contable', 50)->nullable();
            $table->string('codigo_ftech', 20)->nullable();
            $table->foreignId('puc_id')->nullable()->constrained('puc')->nullOnDelete();
            $table->timestamps();
        });

        // Cajas de Compensación
        Schema::create('cajas_compensacion', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('codigo_pila', 10)->nullable()->index();
            $table->string('nit', 20)->nullable();
            $table->string('digito_verificacion', 2)->nullable();
            $table->string('tercero_contable', 50)->nullable();
            $table->string('codigo_ftech', 20)->nullable();
            $table->foreignId('puc_id')->nullable()->constrained('puc')->nullOnDelete();
            $table->timestamps();
        });

        // Operadores PILA
        Schema::create('operadores_pila', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('url_login')->nullable();
            $table->timestamps();
        });

        // Riesgos Profesionales (niveles)
        Schema::create('riesgos_profesionales', function (Blueprint $table) {
            $table->id();
            $table->string('nivel', 10);
            $table->decimal('porcentaje', 8, 4)->default(0);
            $table->timestamps();
        });

        // Tabla UPC (cotizaciones)
        Schema::create('tabla_upc', function (Blueprint $table) {
            $table->id();
            $table->string('grupo', 50)->nullable();
            $table->decimal('limite_inferior', 15, 2)->default(0);
            $table->decimal('limite_superior', 15, 2)->default(0);
            $table->decimal('zona_normal', 15, 2)->default(0);
            $table->decimal('zona_especial', 15, 2)->default(0);
            $table->decimal('zona_urbana', 15, 2)->default(0);
            $table->string('genero', 10)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tabla_upc');
        Schema::dropIfExists('riesgos_profesionales');
        Schema::dropIfExists('operadores_pila');
        Schema::dropIfExists('cajas_compensacion');
        Schema::dropIfExists('arls');
        Schema::dropIfExists('eps');
        Schema::dropIfExists('afps');
    }
};
