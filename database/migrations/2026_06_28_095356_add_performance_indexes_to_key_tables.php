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
        Schema::table('paiement', function (Blueprint $table) {
            $table->index('AnneeScolaire');
            $table->index('DatePaiement');
        });

        Schema::table('moratoire', function (Blueprint $table) {
            $table->index('DateLimiteMoratoire');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('paiement', function (Blueprint $table) {
            $table->dropIndex(['AnneeScolaire']);
            $table->dropIndex(['DatePaiement']);
        });

        Schema::table('moratoire', function (Blueprint $table) {
            $table->dropIndex(['DateLimiteMoratoire']);
        });
    }
};
