<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE settings MODIFY currentY VARCHAR(50) NOT NULL');

        foreach (DB::table('settings')->get() as $setting) {
            $current = $setting->currentY;

            if ($current === null || $current === '') {
                continue;
            }

            if (ctype_digit((string) $current)) {
                $query = DB::table('anneescolaire')->where('IdAnneeScolaire', $current);
                if ($setting->ecole_id) {
                    $query->where('ecole_id', $setting->ecole_id);
                }

                $libelle = $query->value('libelle');
                if ($libelle) {
                    DB::table('settings')->where('id', $setting->id)->update(['currentY' => $libelle]);
                }
            }
        }
    }

    public function down(): void
    {
        foreach (DB::table('settings')->get() as $setting) {
            $current = $setting->currentY;

            if ($current === null || $current === '' || ctype_digit((string) $current)) {
                continue;
            }

            $query = DB::table('anneescolaire')->where('libelle', $current);
            if ($setting->ecole_id) {
                $query->where('ecole_id', $setting->ecole_id);
            }

            $id = $query->value('IdAnneeScolaire');
            if ($id) {
                DB::table('settings')->where('id', $setting->id)->update(['currentY' => (string) $id]);
            }
        }

        DB::statement('ALTER TABLE settings MODIFY currentY INT UNSIGNED NOT NULL');
    }
};
