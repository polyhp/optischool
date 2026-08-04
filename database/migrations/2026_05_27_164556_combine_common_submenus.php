<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Rename 'Paiement' to 'Paiements & Stats'
        DB::table('submenus')
            ->where('idsubmenu', 13)
            ->update(['submenu' => 'Paiements & Stats']);

        // 2. Delete redundant 'Stat Paye'
        DB::table('submenus')
            ->where('idsubmenu', 47)
            ->delete();

        // 3. Delete redundant Parametres Systeme submenus
        DB::table('submenus')
            ->whereIn('idsubmenu', [34, 37, 49])
            ->delete();
            
        // Rename Configurations to Paramètres / Configurations
        DB::table('submenus')
            ->where('idsubmenu', 31)
            ->update(['submenu' => 'Configurations']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('submenus')
            ->where('idsubmenu', 13)
            ->update(['submenu' => 'Paiement']);

        DB::table('submenus')->insertOrIgnore([
            [
                'idsubmenu' => 47,
                'idmenu' => 1,
                'submenu' => 'Stat Paye',
                'refer' => 'statPay.php',
                'ordre' => 3,
            ],
            [
                'idsubmenu' => 49,
                'idmenu' => 13,
                'submenu' => 'Personaliser',
                'refer' => 'perso.php',
                'ordre' => 1,
            ],
            [
                'idsubmenu' => 34,
                'idmenu' => 13,
                'submenu' => 'Scolarité',
                'refer' => 'definirScolarite.php',
                'ordre' => 3,
            ],
            [
                'idsubmenu' => 37,
                'idmenu' => 13,
                'submenu' => 'Type Evaluation',
                'refer' => 'typeEv.php',
                'ordre' => 5,
            ]
        ]);
    }
};
