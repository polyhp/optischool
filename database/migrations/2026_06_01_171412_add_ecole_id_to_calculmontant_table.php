<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('calculmontant', function (Blueprint $table) {
            $table->unsignedInteger('ecole_id')->nullable()->after('IdCalculMontant');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('calculmontant', function (Blueprint $table) {
            $table->dropColumn('ecole_id');
        });
    }
};
