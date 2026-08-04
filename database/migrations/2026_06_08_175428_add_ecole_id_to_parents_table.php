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
        Schema::table('parents', function (Blueprint $table) {
            if (!Schema::hasColumn('parents', 'ecole_id')) {
                $table->unsignedBigInteger('ecole_id')->nullable()->after('IdParent');
                $table->foreign('ecole_id')->references('id')->on('ecoles')->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parents', function (Blueprint $table) {
            if (Schema::hasColumn('parents', 'ecole_id')) {
                $table->dropForeignKey(['ecole_id']);
                $table->dropColumn('ecole_id');
            }
        });
    }
};
