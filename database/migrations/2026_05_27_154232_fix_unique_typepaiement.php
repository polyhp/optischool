<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('typepaiement', function (Blueprint $table) {
            $table->dropUnique('LibelleTypePaiement');
            $table->unique(['ecole_id', 'LibelleTypePaiement']);
        });

        // Populate default payment types for any school that is missing them
        $ecoles = \DB::table('ecoles')->get();
        $defaultTypes = ['SCOLARITE', 'INSCRIPTION', 'FRAIS DIVERS', 'TD', 'REDUCTION'];

        foreach ($ecoles as $ecole) {
            foreach ($defaultTypes as $type) {
                $exists = \DB::table('typepaiement')
                    ->where('ecole_id', $ecole->id)
                    ->where('LibelleTypePaiement', $type)
                    ->exists();

                if (!$exists) {
                    \DB::table('typepaiement')->insert([
                        'ecole_id' => $ecole->id,
                        'LibelleTypePaiement' => $type,
                        'Montant' => 0,
                        'IdNiveau' => 0,
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('typepaiement', function (Blueprint $table) {
            $table->dropUnique(['ecole_id', 'LibelleTypePaiement']);
            $table->unique('LibelleTypePaiement');
        });
    }
};
