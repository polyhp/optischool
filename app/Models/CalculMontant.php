<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

use App\Traits\BelongsToEcole;

class CalculMontant extends Model
{
    use BelongsToEcole;

    protected $table = 'calculmontant';
    
    protected $primaryKey = 'IdCalculMontant';
    
    protected $fillable = [
        'IdInscription',
        'reste_total',
        'reste_tranche',
        'ecole_id',
    ];

    /**
     * Get the student enrollment associated with the calculation.
     */
    public function inscription(): BelongsTo
    {
        return $this->belongsTo(Inscription::class, 'IdInscription', 'IdInscription');
    }

    /**
     * Perform calculation and store reste_total (scolarite only) and reste_tranche.
     *
     * @param int $inscriptionId
     * @return CalculMontant|null
     */
    public static function recalculate(int $inscriptionId): ?self
    {
        $inscription = Inscription::find($inscriptionId);
        if (!$inscription) {
            return null;
        }

        $yearId = $inscription->AnneeScolaire;
        $levelId = $inscription->classe?->IdNiveau;

        $ecoleId = $inscription->ecole_id;
        $scolariteType = \App\Models\TypePaiement::where('ecole_id', $ecoleId)
            ->where('LibelleTypePaiement', 'SCOLARITE')
            ->first();
        $scolariteTypeId = $scolariteType ? $scolariteType->IdTypePaiement : 1;

        // 1. Calculate Expected Scolarite scoped to school
        $scolariteConfig = MontantFrais::where('IdAnneeScolaire', $yearId)
            ->when($ecoleId, fn($q) => $q->where('ecole_id', $ecoleId))
            ->where('IdNiveau', $levelId)
            ->where('IdTypePaiement', $scolariteTypeId)
            ->first();
        $expectedScolarite = $scolariteConfig ? $scolariteConfig->Montant : 0;

        // 2. Calculate Paid Scolarite
        $paidScolarite = DB::table('paiement')
            ->where('ecole_id', $ecoleId)
            ->where('AnneeScolaire', $yearId)
            ->where('IdInscription', $inscriptionId)
            ->where('IdTypePaiement', $scolariteTypeId)
            ->where('EstAnnule', 0)
            ->sum('MontantPaye');

        $resteTotal = max(0, $expectedScolarite - $paidScolarite);

        // 3. Calculate remaining of the current active tranche
        $resteTranche = 0;
        $levelTranches = DB::table('tranche')
            ->where('ecole_id', $inscription->ecole_id)
            ->where('IdAnneeScolaire', $yearId)
            ->where('IdNiveau', $levelId)
            ->orderBy('DateLimitePaiement', 'asc')
            ->get();
        
        if ($levelTranches->isNotEmpty()) {
            $accumulated = 0;
            $foundActive = false;
            foreach ($levelTranches as $t) {
                $accumulated += $t->MontantTranche;
                if ($paidScolarite < $accumulated) {
                    $resteTranche = $accumulated - $paidScolarite;
                    $foundActive = true;
                    break;
                }
            }
            if (!$foundActive) {
                $resteTranche = 0;
            }
        } else {
            $resteTranche = 0;
        }

        // 4. Update or Create calculation entry in the database, ensuring ecole_id is set
        return self::updateOrCreate(
            ['IdInscription' => $inscriptionId, 'ecole_id' => $inscription->ecole_id],
            [
                'reste_total' => $resteTotal,
                'reste_tranche' => $resteTranche,
                'ecole_id' => $inscription->ecole_id,
            ]
        );
    }
}
