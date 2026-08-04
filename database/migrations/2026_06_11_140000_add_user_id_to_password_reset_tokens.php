<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('password_reset_tokens')) {
            return;
        }

        Schema::table('password_reset_tokens', function (Blueprint $table) {
            if (!Schema::hasColumn('password_reset_tokens', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('email');
            }
        });

        // Migrate existing rows keyed by email to user_id when possible
        $rows = DB::table('password_reset_tokens')->whereNull('user_id')->get();
        foreach ($rows as $row) {
            $user = DB::table('users')->where('email', $row->email)->orderBy('id')->first();
            if ($user) {
                DB::table('password_reset_tokens')->where('email', $row->email)->update(['user_id' => $user->id]);
            }
        }

        Schema::table('password_reset_tokens', function (Blueprint $table) {
            $table->dropPrimary(['email']);
        });

        Schema::table('password_reset_tokens', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
            $table->primary('user_id');
            $table->index('email');
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('password_reset_tokens') || !Schema::hasColumn('password_reset_tokens', 'user_id')) {
            return;
        }

        Schema::table('password_reset_tokens', function (Blueprint $table) {
            $table->dropPrimary(['user_id']);
            $table->dropIndex(['email']);
        });

        Schema::table('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary()->change();
            $table->dropColumn('user_id');
        });
    }
};
