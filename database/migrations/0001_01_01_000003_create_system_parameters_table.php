<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_parameters', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group', 100)->default('general')->index();
            $table->string('description')->nullable();
            $table->string('type', 20)->default('string'); // string, integer, boolean, json
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('body')->nullable();
            $table->string('type', 50)->default('info'); // info, warning, error, success
            $table->string('link')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'read_at']);
        });

        Schema::create('module_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('module', 100);
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('module');
        });

        Schema::create('company_permissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('empresa_cliente_id')->index();
            $table->foreignId('module_permission_id')->constrained('module_permissions')->cascadeOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['empresa_cliente_id', 'module_permission_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_permissions');
        Schema::dropIfExists('module_permissions');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('system_parameters');
    }
};
