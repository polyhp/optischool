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
        // Mark SCOLARITE and INSCRIPTION types as principal
        DB::table('typepaiement')
            ->whereIn('LibelleTypePaiement', ['SCOLARITE', 'INSCRIPTION'])
            ->update(['IsPrincipal' => 1]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove the IsPrincipal flag
        DB::table('typepaiement')
            ->update(['IsPrincipal' => 0]);
    }
};
