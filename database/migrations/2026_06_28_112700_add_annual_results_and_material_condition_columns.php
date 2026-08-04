<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inscription', function (Blueprint $table) {
            $table->string('decision_annuelle')->nullable()->after('Statut');
            $table->text('commentaire_annuel')->nullable()->after('decision_annuelle');
        });

        Schema::table('materiel_items', function (Blueprint $table) {
            $table->string('etat_physique')->default('Neuf')->after('etat');
        });

        Schema::table('materiel_item_events', function (Blueprint $table) {
            $table->string('etat_physique')->nullable()->after('employe_id');
        });
    }

    public function down(): void
    {
        Schema::table('inscription', function (Blueprint $table) {
            $table->dropColumn(['decision_annuelle', 'commentaire_annuel']);
        });

        Schema::table('materiel_items', function (Blueprint $table) {
            $table->dropColumn('etat_physique');
        });

        Schema::table('materiel_item_events', function (Blueprint $table) {
            $table->dropColumn('etat_physique');
        });
    }
};
