<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tipos de PUC (se crea primero porque PUC lo referencia)
        Schema::create('tipos_puc', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('codigo', 20)->nullable();
            $table->string('documento', 50)->nullable();
            $table->integer('consecutivo')->default(0);
            $table->timestamps();
        });

        // Plan Único de Cuentas
        Schema::create('puc', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('cuenta', 20)->index();
            $table->string('naturaleza', 10)->nullable(); // debito, credito
            $table->foreignId('tipo_puc_id')->nullable()->constrained('tipos_puc')->nullOnDelete();
            $table->timestamps();
        });

        // Códigos PUC (asignaciones débito/crédito)
        Schema::create('codigos_puc', function (Blueprint $table) {
            $table->id();
            $table->string('debito', 20)->nullable();
            $table->string('credito', 20)->nullable();
            $table->foreignId('tipo_puc_id')->nullable()->constrained('tipos_puc')->nullOnDelete();
            $table->foreignId('cuenta_puc_id')->nullable()->constrained('puc')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('codigos_puc');
        Schema::dropIfExists('puc');
        Schema::dropIfExists('tipos_puc');
    }
};
