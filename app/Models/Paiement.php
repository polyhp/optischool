<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    use BelongsToEcole;

    protected $table = 'paiement';
    protected $primaryKey = 'IdPaiement';
    public $timestamps = true;

    protected $fillable = [
        'IdInscription',
        'DatePaiement',
        'DateSaisie',
        'MontantPaye',
        'EstAnnule',
        'Observation',
        'IdTranche',
        'IdTypePaiement',
        'AnneeScolaire',
        'IdMontantFrais',
    ];

    public function inscription()
    {
        return $this->belongsTo(Inscription::class, 'IdInscription', 'IdInscription');
    }

    public function tranche()
    {
        return $this->belongsTo(Tranche::class, 'IdTranche', 'IdTranche');
    }

    public function typePaiement()
    {
        return $this->belongsTo(TypePaiement::class, 'IdTypePaiement', 'IdTypePaiement');
    }

    public function anneeScolaire()
    {
        return $this->belongsTo(AnneeScolaire::class, 'AnneeScolaire', 'IdAnneeScolaire');
    }

    public function montantFrais()
    {
        return $this->belongsTo(MontantFrais::class, 'IdMontantFrais', 'IdMontantFrais');
    }
}
