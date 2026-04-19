<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sub_nominas', function (Blueprint $table) {
            $table->foreignId('nomina_mes_id')->nullable()->after('id')
                ->constrained('nominas_mes')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sub_nominas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('nomina_mes_id');
        });
    }
};
