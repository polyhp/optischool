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
        Schema::table('bulletin', function (Blueprint $table) {
            $table->boolean('parent_signed')->default(0);
            $table->timestamp('parent_signed_at')->nullable();
            $table->string('decision_enseignant')->nullable();
            $table->string('avis_enseignant')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bulletin', function (Blueprint $table) {
            $table->dropColumn(['parent_signed', 'parent_signed_at', 'decision_enseignant', 'avis_enseignant']);
        });
    }
};
