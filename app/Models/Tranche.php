<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class Tranche extends Model
{
    use BelongsToEcole;

    protected $table = 'tranche';
    protected $primaryKey = 'IdTranche';
    public $timestamps = false;

    protected $fillable = [
        'ecole_id',
        'IdNiveau',
        'IdAnneeScolaire',
        'DateLimitePaiement',
        'MontantTranche',
        'Etat',
    ];

    public function niveau()
    {
        return $this->belongsTo(Niveau::class, 'IdNiveau', 'IdNiveau');
    }

    public function anneeScolaire()
    {
        return $this->belongsTo(AnneeScolaire::class, 'IdAnneeScolaire', 'IdAnneeScolaire');
    }
}
