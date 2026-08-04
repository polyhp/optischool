<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add ecole_id to salaire_paiements
        if (Schema::hasTable('salaire_paiements') && !Schema::hasColumn('salaire_paiements', 'ecole_id')) {
            Schema::table('salaire_paiements', function (Blueprint $table) {
                $table->unsignedBigInteger('ecole_id')->nullable()->after('id');
                $table->foreign('ecole_id')->references('id')->on('ecoles')->onDelete('cascade');
            });
        }

        // Add ecole_id to materiels
        if (Schema::hasTable('materiels') && !Schema::hasColumn('materiels', 'ecole_id')) {
            Schema::table('materiels', function (Blueprint $table) {
                $table->unsignedBigInteger('ecole_id')->nullable()->after('id');
                $table->foreign('ecole_id')->references('id')->on('ecoles')->onDelete('cascade');
            });
        }

        // Add ecole_id to materiel_movements
        if (Schema::hasTable('materiel_movements') && !Schema::hasColumn('materiel_movements', 'ecole_id')) {
            Schema::table('materiel_movements', function (Blueprint $table) {
                $table->unsignedBigInteger('ecole_id')->nullable()->after('id');
                $table->foreign('ecole_id')->references('id')->on('ecoles')->onDelete('cascade');
            });
        }

        // Backfill existing records with the first school ID
        $firstEcole = DB::table('ecoles')->first();
        $defaultEcoleId = $firstEcole ? $firstEcole->id : 1;

        if (Schema::hasTable('salaire_paiements')) {
            DB::table('salaire_paiements')->whereNull('ecole_id')->update(['ecole_id' => $defaultEcoleId]);
        }
        if (Schema::hasTable('materiels')) {
            DB::table('materiels')->whereNull('ecole_id')->update(['ecole_id' => $defaultEcoleId]);
        }
        if (Schema::hasTable('materiel_movements')) {
            DB::table('materiel_movements')->whereNull('ecole_id')->update(['ecole_id' => $defaultEcoleId]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('salaire_paiements') && Schema::hasColumn('salaire_paiements', 'ecole_id')) {
            Schema::table('salaire_paiements', function (Blueprint $table) {
                $table->dropForeign(['ecole_id']);
                $table->dropColumn('ecole_id');
            });
        }

        if (Schema::hasTable('materiels') && Schema::hasColumn('materiels', 'ecole_id')) {
            Schema::table('materiels', function (Blueprint $table) {
                $table->dropForeign(['ecole_id']);
                $table->dropColumn('ecole_id');
            });
        }

        if (Schema::hasTable('materiel_movements') && Schema::hasColumn('materiel_movements', 'ecole_id')) {
            Schema::table('materiel_movements', function (Blueprint $table) {
                $table->dropForeign(['ecole_id']);
                $table->dropColumn('ecole_id');
            });
        }
    }
};
