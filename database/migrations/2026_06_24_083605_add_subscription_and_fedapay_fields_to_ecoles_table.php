<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ecoles', function (Blueprint $table) {
            $table->timestamp('premium_ends_at')->nullable()->after('premium_at');
            $table->string('fedapay_public_key')->nullable()->after('premium_ends_at');
            $table->string('fedapay_secret_key')->nullable()->after('fedapay_public_key');
            $table->string('fedapay_environment')->default('sandbox')->after('fedapay_secret_key');
        });
    }

    public function down(): void
    {
        Schema::table('ecoles', function (Blueprint $table) {
            $table->dropColumn(['premium_ends_at', 'fedapay_public_key', 'fedapay_secret_key', 'fedapay_environment']);
        });
    }
};
