<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tipos de productos
        Schema::create('tipos_producto', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('unidad_medida', 20)->nullable();
            $table->timestamps();
        });

        // Proveedores
        Schema::create('proveedores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('nit', 20)->nullable()->index();
            $table->string('telefono', 30)->nullable();
            $table->string('direccion', 250)->nullable();
            $table->string('regimen', 50)->nullable();
            $table->string('forma_pago', 50)->nullable();
            $table->string('plazo_entrega', 50)->nullable();
            $table->string('plazo_pago', 50)->nullable();
            $table->timestamps();
        });

        // Productos
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->decimal('valor', 15, 2)->default(0);
            $table->foreignId('proveedor_id')->nullable()->constrained('proveedores')->nullOnDelete();
            $table->foreignId('tipo_producto_id')->nullable()->constrained('tipos_producto')->nullOnDelete();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Órdenes de compra
        Schema::create('ordenes_compra', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 50)->nullable()->index();
            $table->decimal('valor_total', 15, 2)->default(0);
            $table->decimal('iva_total', 15, 2)->default(0);
            $table->decimal('gran_valor_total', 15, 2)->default(0);
            $table->text('observacion')->nullable();
            $table->string('tipo_empresa', 50)->nullable();
            $table->string('representante_compras', 150)->nullable();
            $table->string('recibe_compras', 150)->nullable();
            $table->string('direccion', 250)->nullable();
            $table->string('forma_pago', 50)->nullable();
            $table->string('plazo_entrega', 50)->nullable();
            $table->string('plazo_pago', 50)->nullable();
            $table->foreignId('proveedor_id')->nullable()->constrained('proveedores')->nullOnDelete();
            $table->timestamps();
        });

        // Detalle de órdenes de compra
        Schema::create('detalle_ordenes_compra', function (Blueprint $table) {
            $table->id();
            $table->integer('cantidad')->default(1);
            $table->decimal('valor', 15, 2)->default(0);
            $table->decimal('iva', 15, 2)->default(0);
            $table->decimal('valor_total', 15, 2)->default(0);
            $table->foreignId('proveedor_id')->nullable()->constrained('proveedores')->nullOnDelete();
            $table->foreignId('producto_id')->nullable()->constrained('productos')->nullOnDelete();
            $table->foreignId('orden_compra_id')->constrained('ordenes_compra')->cascadeOnDelete();
            $table->timestamps();
        });

        // Productos a comprar (solicitudes)
        Schema::create('productos_a_comprar', function (Blueprint $table) {
            $table->id();
            $table->integer('cantidad')->default(1);
            $table->decimal('valor', 15, 2)->default(0);
            $table->decimal('iva', 15, 2)->default(0);
            $table->decimal('valor_total', 15, 2)->default(0);
            $table->boolean('compra_generada')->default(false);
            $table->foreignId('proveedor_id')->nullable()->constrained('proveedores')->nullOnDelete();
            $table->foreignId('producto_id')->nullable()->constrained('productos')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos_a_comprar');
        Schema::dropIfExists('detalle_ordenes_compra');
        Schema::dropIfExists('ordenes_compra');
        Schema::dropIfExists('productos');
        Schema::dropIfExists('proveedores');
        Schema::dropIfExists('tipos_producto');
    }
};
