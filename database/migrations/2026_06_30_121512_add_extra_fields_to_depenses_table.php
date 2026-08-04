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
        Schema::table('depenses', function (Blueprint $table) {
            $table->date('date_saisie')->nullable()->after('beneficiaire');
            $table->text('commentaire')->nullable()->after('date_saisie');
            $table->string('piece_jointe', 255)->nullable()->after('commentaire');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('depenses', function (Blueprint $table) {
            $table->dropColumn(['date_saisie', 'commentaire', 'piece_jointe']);
        });
    }
};
