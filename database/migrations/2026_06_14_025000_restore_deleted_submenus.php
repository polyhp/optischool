<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Restore the 4 deleted submenus if they don't exist
        DB::table('submenus')->insertOrIgnore([
            [
                'idsubmenu' => 47,
                'idmenu' => 1,
                'submenu' => 'Stat Paye',
                'refer' => 'statPay.php',
                'ordre' => 25,
            ],
            [
                'idsubmenu' => 49,
                'idmenu' => 13,
                'submenu' => 'Personaliser',
                'refer' => 'perso.php',
                'ordre' => 50,
            ],
            [
                'idsubmenu' => 34,
                'idmenu' => 13,
                'submenu' => 'Scolarité',
                'refer' => 'definirScolarite.php',
                'ordre' => 220,
            ],
            [
                'idsubmenu' => 37,
                'idmenu' => 13,
                'submenu' => 'Type Evaluation',
                'refer' => 'typeEv.php',
                'ordre' => 230,
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('submenus')
            ->whereIn('idsubmenu', [47, 49, 34, 37])
            ->delete();
    }
};
