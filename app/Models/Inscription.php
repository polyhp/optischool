<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    use BelongsToEcole;

    protected $table = 'inscription';
    protected $primaryKey = 'IdInscription';
    public $timestamps = false;

    protected $fillable = [
        'IdApprenant',
        'IdClasse',
        'AnneeScolaire',
        'Etat',
        'DateAbandon',
        'Statut',
        'TotalPayeInscription',
        'ResteAPayerInscription',
        'decision_annuelle',
        'commentaire_annuel',
    ];

    public function apprenant()
    {
        return $this->belongsTo(Apprenant::class, 'IdApprenant', 'IdApprenant');
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class, 'IdClasse', 'IdClasse');
    }

    public function anneeScolaire()
    {
        return $this->belongsTo(AnneeScolaire::class, 'AnneeScolaire', 'IdAnneeScolaire');
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'IdInscription', 'IdInscription');
    }

    public function presences()
    {
        return $this->hasMany(Presence::class, 'id_inscription', 'IdInscription');
    }

    public function notes()
    {
        return $this->hasMany(Note::class, 'id_inscription', 'IdInscription');
    }

    public function calculMontant()
    {
        return $this->hasOne(CalculMontant::class, 'IdInscription', 'IdInscription');
    }

    /**
     * Get details of the current active unpaid tranche.
     */
    public function getCurrentTrancheInfo(): string
    {
        $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();
        $levelId = $this->classe?->IdNiveau;

        if (!$levelId) {
            return 'Aucun niveau associé';
        }

        // Fetch all tranches for this level
        $tranchesList = \App\Models\Tranche::where('IdAnneeScolaire', $currentYearId)
            ->where('IdNiveau', $levelId)
            ->orderBy('DateLimitePaiement', 'asc')
            ->get();

        if ($tranchesList->isEmpty()) {
            return 'Aucun échéancier configuré';
        }

        $ecoleId = $this->ecole_id;
        $scolariteType = \App\Models\TypePaiement::where('ecole_id', $ecoleId)
            ->where('LibelleTypePaiement', 'SCOLARITE')
            ->first();
        $scolariteTypeId = $scolariteType ? $scolariteType->IdTypePaiement : 1;

        // Fetch paid scolarite
        $paidScol = \Illuminate\Support\Facades\DB::table('paiement')
            ->where('AnneeScolaire', $currentYearId)
            ->where('IdInscription', $this->IdInscription)
            ->where('IdTypePaiement', $scolariteTypeId) // SCOLARITE
            ->where('EstAnnule', 0)
            ->sum('MontantPaye');

        $accumulated = 0;
        foreach ($tranchesList as $index => $tranche) {
            $num = $index + 1;
            $accumulated += $tranche->MontantTranche;
            if ($paidScol < $accumulated) {
                $remaining = $accumulated - $paidScol;
                $dateFormatted = date('d/m/Y', strtotime($tranche->DateLimitePaiement));
                $amountFormatted = number_format($tranche->MontantTranche, 0, ',', ' ');
                $remFormatted = number_format($remaining, 0, ',', ' ');
                return "Tranche {$num} (limite: {$dateFormatted}) — {$amountFormatted} F (Reste: {$remFormatted} F)";
            }
        }

        return 'Scolarité entièrement soldée 🎉';
    }
}
