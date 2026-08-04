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
        Schema::table('employes', function (Blueprint $table) {
            $table->integer('idtypesemploye')->nullable()->change();
            $table->string('tel', 50)->nullable()->change();
            $table->string('sexe', 50)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employes', function (Blueprint $table) {
            $table->integer('idtypesemploye')->nullable(false)->change();
            $table->string('tel', 50)->nullable(false)->change();
            $table->string('sexe', 50)->nullable(false)->change();
        });
    }
};
