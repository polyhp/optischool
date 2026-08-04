<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tables = [
            'anneescolaire', 'apprenants', 'bulletin', 'classes', 'cours', 'currents', 
            'cycle', 'depenses', 'direction', 'typesemploye', 'employes', 'famille', 
            'infos', 'inscription', 'lecon', 'menus', 'moratoire', 'niveaux', 'notes', 
            'parents', 'paiement', 'presences', 'salaire', 'scolarite', 'settings', 
            'submenus', 'tranche', 'type_evaluation', 'typepaiement', 'typepaievalue', 
            'typesdepense'
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Load and execute SQL dump
        $sql = file_get_contents(database_path('opti-class_dump.sql'));
        DB::unprepared($sql);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'anneescolaire', 'apprenants', 'bulletin', 'classes', 'cours', 'currents', 
            'cycle', 'depenses', 'direction', 'typesemploye', 'employes', 'famille', 
            'infos', 'inscription', 'lecon', 'menus', 'moratoire', 'niveaux', 'notes', 
            'parents', 'paiement', 'presences', 'salaire', 'scolarite', 'settings', 
            'submenus', 'tranche', 'type_evaluation', 'typepaiement', 'typepaievalue', 
            'typesdepense'
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
