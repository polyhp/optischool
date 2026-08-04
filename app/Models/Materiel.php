<?php

namespace App\Models;

use App\Traits\BelongsToEcole;
use Illuminate\Database\Eloquent\Model;

class Materiel extends Model
{
    use BelongsToEcole;

    protected $table = 'materiels';
    protected $fillable = [
        'designation',
        'categorie',
        'quantite',
        'localisation',
        'etat',
        'responsable',
    ];

    public function movements()
    {
        return $this->hasMany(MaterielMovement::class, 'materiel_id', 'id');
    }
}
