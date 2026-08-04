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
        // Add ecole_id to montantfrais table
        Schema::table('montantfrais', function (Blueprint $table) {
            if (!Schema::hasColumn('montantfrais', 'ecole_id')) {
                $table->unsignedBigInteger('ecole_id')->nullable()->after('IdMontantFrais');
                $table->foreign('ecole_id')->references('id')->on('ecoles')->onDelete('cascade');
            }
        });

        // Add ecole_id to tranche table
        Schema::table('tranche', function (Blueprint $table) {
            if (!Schema::hasColumn('tranche', 'ecole_id')) {
                $table->unsignedBigInteger('ecole_id')->nullable()->after('IdTranche');
                $table->foreign('ecole_id')->references('id')->on('ecoles')->onDelete('cascade');
            }
        });

        // Assign existing records to first school for backwards compatibility
        $firstSchoolId = DB::table('ecoles')->orderBy('id')->value('id');
        if ($firstSchoolId) {
            DB::table('montantfrais')
                ->whereNull('ecole_id')
                ->update(['ecole_id' => $firstSchoolId]);
            
            DB::table('tranche')
                ->whereNull('ecole_id')
                ->update(['ecole_id' => $firstSchoolId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop ecole_id from montantfrais table
        Schema::table('montantfrais', function (Blueprint $table) {
            if (Schema::hasColumn('montantfrais', 'ecole_id')) {
                $table->dropForeignKey(['ecole_id']);
                $table->dropColumn('ecole_id');
            }
        });

        // Drop ecole_id from tranche table
        Schema::table('tranche', function (Blueprint $table) {
            if (Schema::hasColumn('tranche', 'ecole_id')) {
                $table->dropForeignKey(['ecole_id']);
                $table->dropColumn('ecole_id');
            }
        });
    }
};
