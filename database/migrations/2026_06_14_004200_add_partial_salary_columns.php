<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salaire_paiements', function (Blueprint $table) {
            DB::statement("ALTER TABLE salaire_paiements MODIFY COLUMN statut ENUM('paid', 'unpaid', 'partial') NOT NULL DEFAULT 'unpaid'");
            
            $table->bigInteger('montant_paye')->unsigned()->default(0)->after('montant');
            $table->bigInteger('reste_a_payer')->unsigned()->default(0)->after('montant_paye');
        });
    }

    public function down(): void
    {
        Schema::table('salaire_paiements', function (Blueprint $table) {
            $table->dropColumn(['montant_paye', 'reste_a_payer']);
            DB::statement("ALTER TABLE salaire_paiements MODIFY COLUMN statut ENUM('paid', 'unpaid') NOT NULL DEFAULT 'unpaid'");
        });
    }
};
