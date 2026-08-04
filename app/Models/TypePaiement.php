<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class TypePaiement extends Model
{
    use BelongsToEcole;

    protected $table = 'typepaiement';
    protected $primaryKey = 'IdTypePaiement';
    public $timestamps = false;

    protected $fillable = [
        'ecole_id',
        'LibelleTypePaiement',
        'Montant',
        'IdNiveau',
        'IsPrincipal',
    ];
}
