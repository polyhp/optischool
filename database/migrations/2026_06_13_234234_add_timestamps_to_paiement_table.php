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
        Schema::table('paiement', function (Blueprint $table) {
            $table->timestamps();
        });

        // Set created_at and updated_at to DateSaisie for existing records
        DB::statement('UPDATE paiement SET created_at = DateSaisie, updated_at = DateSaisie');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('paiement', function (Blueprint $table) {
            $table->dropTimestamps();
        });
    }
};
