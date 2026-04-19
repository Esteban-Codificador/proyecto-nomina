<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tipos de activo
        Schema::create('tipos_activo', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // Clasificaciones de activos
        Schema::create('clasificaciones_activos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->foreignId('tipo_activo_id')->constrained('tipos_activo')->cascadeOnDelete();
            $table->timestamps();
        });

        // Sub-clasificaciones de activos
        Schema::create('subclasificaciones_activos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->foreignId('clasificacion_activo_id')->constrained('clasificaciones_activos')->cascadeOnDelete();
            $table->timestamps();
        });

        // Estados de activos
        Schema::create('estados_activos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // Campos específicos de activos
        Schema::create('campos_especificos_activos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // Activos fijos
        Schema::create('activos_fijos', function (Blueprint $table) {
            $table->id();
            $table->string('numero_inventario', 50)->nullable()->index();
            $table->string('nombre');
            $table->string('serial', 100)->nullable();
            $table->text('caracteristicas')->nullable();
            $table->foreignId('tipo_activo_id')->nullable()->constrained('tipos_activo')->nullOnDelete();
            $table->foreignId('clasificacion_activo_id')->nullable()->constrained('clasificaciones_activos')->nullOnDelete();
            $table->foreignId('subclasificacion_activo_id')->nullable()->constrained('subclasificaciones_activos')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->nullable()->constrained('empresas_cliente')->nullOnDelete();
            $table->foreignId('estado_activo_id')->nullable()->constrained('estados_activos')->nullOnDelete();
            $table->timestamps();
        });

        // Actas de entrega de activos
        Schema::create('actas_entrega_activos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_entrega');
            $table->string('responsable', 150)->nullable();
            $table->string('acta_firmada')->nullable();
            $table->string('ciudad', 100)->nullable();
            $table->string('centro_productivo', 100)->nullable();
            $table->foreignId('usuario_creacion_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('empresa_cliente_id')->nullable()->constrained('empresas_cliente')->nullOnDelete();
            $table->timestamps();
        });

        // Historial de ubicación de activos
        Schema::create('historial_ubicacion_activos', function (Blueprint $table) {
            $table->id();
            $table->string('responsable', 150)->nullable();
            $table->string('imagen_entrega')->nullable();
            $table->date('fecha_entrega');
            $table->text('observaciones')->nullable();
            $table->string('centro_productivo', 100)->nullable();
            $table->foreignId('activo_fijo_id')->constrained('activos_fijos')->cascadeOnDelete();
            $table->foreignId('usuario_creacion_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('acta_entrega_id')->nullable()->constrained('actas_entrega_activos')->nullOnDelete();
            $table->timestamps();
        });

        // Mantenimientos de activos
        Schema::create('mantenimientos_activos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_entrega')->nullable();
            $table->string('ejecutor', 150)->nullable();
            $table->text('observaciones')->nullable();
            $table->string('clasificacion', 50)->nullable();
            $table->string('tipo', 50)->nullable();
            $table->foreignId('activo_fijo_id')->constrained('activos_fijos')->cascadeOnDelete();
            $table->foreignId('usuario_creacion_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Especificaciones físicas
        Schema::create('especificaciones_fisicas', function (Blueprint $table) {
            $table->id();
            $table->string('parte', 100)->nullable();
            $table->string('marca', 100)->nullable();
            $table->string('modelo', 100)->nullable();
            $table->string('serie', 100)->nullable();
            $table->foreignId('activo_fijo_id')->constrained('activos_fijos')->cascadeOnDelete();
            $table->timestamps();
        });

        // Especificaciones de software
        Schema::create('especificaciones_software', function (Blueprint $table) {
            $table->id();
            $table->string('software', 150);
            $table->string('tipo', 50)->nullable();
            $table->string('version', 50)->nullable();
            $table->string('serie', 100)->nullable();
            $table->string('arquitectura', 20)->nullable();
            $table->string('licencia', 100)->nullable();
            $table->text('observaciones')->nullable();
            $table->foreignId('activo_fijo_id')->constrained('activos_fijos')->cascadeOnDelete();
            $table->timestamps();
        });

        // Especificaciones técnicas
        Schema::create('especificaciones_tecnicas', function (Blueprint $table) {
            $table->id();
            $table->string('valor')->nullable();
            $table->foreignId('activo_fijo_id')->constrained('activos_fijos')->cascadeOnDelete();
            $table->foreignId('campo_especifico_id')->nullable()->constrained('campos_especificos_activos')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('especificaciones_tecnicas');
        Schema::dropIfExists('especificaciones_software');
        Schema::dropIfExists('especificaciones_fisicas');
        Schema::dropIfExists('mantenimientos_activos');
        Schema::dropIfExists('historial_ubicacion_activos');
        Schema::dropIfExists('actas_entrega_activos');
        Schema::dropIfExists('activos_fijos');
        Schema::dropIfExists('campos_especificos_activos');
        Schema::dropIfExists('estados_activos');
        Schema::dropIfExists('subclasificaciones_activos');
        Schema::dropIfExists('clasificaciones_activos');
        Schema::dropIfExists('tipos_activo');
    }
};
