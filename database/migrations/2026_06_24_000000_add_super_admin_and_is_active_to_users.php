<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add is_active column to users table
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('activation_token');
            }
        });

        // 2. Create the default super-admin user
        // We check if username 'admin' or role 'super-admin' already exists
        $exists = DB::table('users')->where('username', 'admin')->exists();

        if (!$exists) {
            DB::table('users')->insert([
                'name' => 'Super Administrateur',
                'email' => 'admin@opticlass.com',
                'username' => 'admin',
                'password' => Hash::make('admin'),
                'role' => 'super-admin',
                'is_active' => true,
                'ecole_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Delete default super-admin
        DB::table('users')->where('role', 'super-admin')->delete();

        // 2. Drop is_active column
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }
};
