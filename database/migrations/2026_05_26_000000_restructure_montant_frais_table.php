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
        // 1. Create the montantfrais table
        Schema::create('montantfrais', function (Blueprint $table) {
            $table->integer('IdMontantFrais', true);
            $table->integer('IdAnneeScolaire');
            $table->integer('IdNiveau');
            $table->integer('IdTypePaiement');
            $table->decimal('Montant', 10, 2);

            // Foreign keys
            $table->foreign('IdAnneeScolaire')->references('IdAnneeScolaire')->on('anneescolaire')->onDelete('cascade');
            $table->foreign('IdNiveau')->references('IdNiveau')->on('niveaux')->onDelete('cascade');
            $table->foreign('IdTypePaiement')->references('IdTypePaiement')->on('typepaiement')->onDelete('cascade');
        });

        // 2. Migrate existing configurations from 'scolarite' and 'typepaievalue'
        if (Schema::hasTable('scolarite')) {
            $scolarites = DB::table('scolarite')->get();
            foreach ($scolarites as $sc) {
                // Inscription (Type 2)
                DB::table('montantfrais')->insert([
                    'IdAnneeScolaire' => $sc->ANNEE_SCOLAIRE_ID,
                    'IdNiveau' => $sc->NIVEAU_ID,
                    'IdTypePaiement' => 2,
                    'Montant' => $sc->FRAIS_INSCRIPTION
                ]);

                // Scolarite (Type 1)
                DB::table('montantfrais')->insert([
                    'IdAnneeScolaire' => $sc->ANNEE_SCOLAIRE_ID,
                    'IdNiveau' => $sc->NIVEAU_ID,
                    'IdTypePaiement' => 1,
                    'Montant' => $sc->FRAIS_SCOLARITE
                ]);
            }
        }

        if (Schema::hasTable('typepaievalue')) {
            $typepaievalues = DB::table('typepaievalue')->get();
            foreach ($typepaievalues as $tp) {
                // Insert for default academic year (ID 1)
                DB::table('montantfrais')->insert([
                    'IdAnneeScolaire' => 1,
                    'IdNiveau' => $tp->IdNiveau,
                    'IdTypePaiement' => $tp->IdTypePaiement,
                    'Montant' => $tp->Montant
                ]);
            }
        }

        // 3. Add IdMontantFrais column to the 'paiement' table
        Schema::table('paiement', function (Blueprint $table) {
            $table->integer('IdMontantFrais')->nullable();
            $table->foreign('IdMontantFrais')->references('IdMontantFrais')->on('montantfrais')->onDelete('set null');
        });

        // 4. Retroactively populate the 'IdMontantFrais' in existing 'paiement' records
        $paiements = DB::table('paiement as p')
            ->join('inscription as i', 'p.IdInscription', '=', 'i.IdInscription')
            ->join('classes as c', 'i.IdClasse', '=', 'c.IdClasse')
            ->select('p.IdPaiement', 'p.AnneeScolaire', 'c.IdNiveau', 'p.IdTypePaiement')
            ->get();

        foreach ($paiements as $p) {
            $matchingConfig = DB::table('montantfrais')
                ->where('IdAnneeScolaire', $p->AnneeScolaire)
                ->where('IdNiveau', $p->IdNiveau)
                ->where('IdTypePaiement', $p->IdTypePaiement)
                ->first();

            if ($matchingConfig) {
                DB::table('paiement')
                    ->where('IdPaiement', $p->IdPaiement)
                    ->update(['IdMontantFrais' => $matchingConfig->IdMontantFrais]);
            }
        }

        // 5. Safely drop legacy tables
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Schema::dropIfExists('scolarite');
        Schema::dropIfExists('typepaievalue');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate dropped tables (simplified version for rollbacks)
        Schema::create('scolarite', function (Blueprint $table) {
            $table->id('ID');
            $table->integer('ANNEE_SCOLAIRE_ID');
            $table->integer('NIVEAU_ID')->unique();
            $table->decimal('FRAIS_INSCRIPTION', 10, 2);
            $table->decimal('FRAIS_SCOLARITE', 10, 2);
            $table->integer('TD');
            $table->decimal('MOYENNE_PASSAGE', 5, 2);
        });

        Schema::create('typepaievalue', function (Blueprint $table) {
            $table->id();
            $table->integer('IdNiveau');
            $table->integer('IdTypePaiement');
            $table->integer('Montant');
        });

        // Drop foreign keys and columns
        Schema::table('paiement', function (Blueprint $table) {
            $table->dropForeign(['IdMontantFrais']);
            $table->dropColumn('IdMontantFrais');
        });

        Schema::dropIfExists('montantfrais');
    }
};
