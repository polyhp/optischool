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
        // 1. Add specific auth/role columns to users table
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'ecole_id')) {
                    $table->unsignedBigInteger('ecole_id')->nullable()->index()->after('id');
                }
                if (!Schema::hasColumn('users', 'role')) {
                    $table->string('role')->default('admin')->after('password'); // admin or employe
                }
                if (!Schema::hasColumn('users', 'employe_id')) {
                    $table->unsignedInteger('employe_id')->nullable()->index()->after('role'); // foreign id to employes
                }
                if (!Schema::hasColumn('users', 'username')) {
                    $table->string('username')->nullable()->unique()->after('email');
                }
                if (!Schema::hasColumn('users', 'activation_token')) {
                    $table->string('activation_token')->nullable()->after('remember_token');
                }
            });
        }

        // 2. Add ecole_id to all multi-tenant tables
        $tables = [
            'anneescolaire', 'apprenants', 'bulletin', 'classes', 'cours', 'cycle', 
            'depenses', 'direction', 'typesemploye', 'employes', 'famille', 'infos', 
            'inscription', 'lecon', 'moratoire', 'niveaux', 'notes', 'parents', 
            'paiement', 'presences', 'salaire', 'scolarite', 'settings', 'tranche', 
            'type_evaluation', 'typepaiement', 'typepaievalue', 'typesdepense'
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'ecole_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->unsignedBigInteger('ecole_id')->nullable()->index();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $columns = ['ecole_id', 'role', 'employe_id', 'username', 'activation_token'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('users', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        $tables = [
            'anneescolaire', 'apprenants', 'bulletin', 'classes', 'cours', 'cycle', 
            'depenses', 'direction', 'typesemploye', 'employes', 'famille', 'infos', 
            'inscription', 'lecon', 'moratoire', 'niveaux', 'notes', 'parents', 
            'paiement', 'presences', 'salaire', 'scolarite', 'settings', 'tranche', 
            'type_evaluation', 'typepaiement', 'typepaievalue', 'typesdepense'
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'ecole_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('ecole_id');
                });
            }
        }
    }
};
