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
        Schema::table('montantfrais', function (Blueprint $table) {
            $table->unsignedBigInteger('ecole_id')->nullable()->index();
        });

        // Set default school ID (1) for existing records
        Illuminate\Support\Facades\DB::table('montantfrais')->whereNull('ecole_id')->update(['ecole_id' => 1]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('montantfrais', function (Blueprint $table) {
            $table->dropColumn('ecole_id');
        });
    }
};
