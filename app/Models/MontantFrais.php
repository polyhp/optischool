<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class MontantFrais extends Model
{
    use BelongsToEcole;

    protected $table = 'montantfrais';
    protected $primaryKey = 'IdMontantFrais';
    public $timestamps = false;

    protected $fillable = [
        'ecole_id',
        'IdAnneeScolaire',
        'IdNiveau',
        'IdTypePaiement',
        'Montant',
    ];

    public function anneeScolaire()
    {
        return $this->belongsTo(AnneeScolaire::class, 'IdAnneeScolaire', 'IdAnneeScolaire');
    }

    public function niveau()
    {
        return $this->belongsTo(Niveau::class, 'IdNiveau', 'IdNiveau');
    }

    public function typePaiement()
    {
        return $this->belongsTo(TypePaiement::class, 'IdTypePaiement', 'IdTypePaiement');
    }
}
