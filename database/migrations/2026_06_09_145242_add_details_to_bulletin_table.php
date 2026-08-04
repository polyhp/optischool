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
        Schema::table('bulletin', function (Blueprint $table) {
            $table->double('moyenne_generale')->nullable();
            $table->double('total_coef')->nullable();
            $table->double('total_weighted')->nullable();
            $table->integer('rang')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bulletin', function (Blueprint $table) {
            $table->dropColumn(['moyenne_generale', 'total_coef', 'total_weighted', 'rang']);
        });
    }
};
