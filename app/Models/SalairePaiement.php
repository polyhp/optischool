<?php

namespace App\Models;

use App\Traits\BelongsToEcole;
use Illuminate\Database\Eloquent\Model;

class SalairePaiement extends Model
{
    use BelongsToEcole;
    protected $table = 'salaire_paiements';
    protected $fillable = [
        'idemploye',
        'mois',
        'annee',
        'montant',
        'montant_paye',
        'reste_a_payer',
        'statut',
        'responsable',
        'date_paiement',
        'commentaire',
    ];

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'idemploye', 'idemploye');
    }
}
