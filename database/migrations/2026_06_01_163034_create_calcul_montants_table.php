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
        Schema::create('calculmontant', function (Blueprint $table) {
            $table->id('IdCalculMontant');
            $table->unsignedInteger('IdInscription')->unique(); // links 1:1 to enrollment
            $table->double('reste_total', 15, 2)->default(0.00);
            $table->double('reste_tranche', 15, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calculmontant');
    }
};
