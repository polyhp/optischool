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
        Schema::table('typepaiement', function (Blueprint $table) {
            // Add IsPrincipal column if it doesn't exist
            if (!Schema::hasColumn('typepaiement', 'IsPrincipal')) {
                $table->boolean('IsPrincipal')->default(0)->after('IdNiveau');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('typepaiement', function (Blueprint $table) {
            // Remove IsPrincipal column if it exists
            if (Schema::hasColumn('typepaiement', 'IsPrincipal')) {
                $table->dropColumn('IsPrincipal');
            }
        });
    }
};
