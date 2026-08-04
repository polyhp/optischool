<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ecoles', function (Blueprint $table) {
            $table->string('plan', 20)->default('trial')->after('is_active');
            $table->timestamp('trial_ends_at')->nullable()->after('plan');
            $table->timestamp('premium_at')->nullable()->after('trial_ends_at');
        });

        // Existing schools are treated as premium subscribers
        DB::table('ecoles')->update([
            'plan' => 'premium',
            'premium_at' => now(),
            'is_active' => true,
        ]);
    }

    public function down(): void
    {
        Schema::table('ecoles', function (Blueprint $table) {
            $table->dropColumn(['plan', 'trial_ends_at', 'premium_at']);
        });
    }
};
