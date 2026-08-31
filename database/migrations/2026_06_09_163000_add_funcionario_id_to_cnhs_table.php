<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('cnhs', 'funcionario_id')) {
            Schema::table('cnhs', function (Blueprint $table) {
                $table->unsignedBigInteger('funcionario_id')->nullable()->after('validade');
            });

            if (Schema::hasColumn('cnhs', 'funcionario')) {
                DB::statement('UPDATE cnhs SET funcionario_id = funcionario');
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('cnhs', 'funcionario_id')) {
            Schema::table('cnhs', function (Blueprint $table) {
                $table->dropColumn('funcionario_id');
            });
        }
    }
};
