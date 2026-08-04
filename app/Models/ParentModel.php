<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class ParentModel extends Model
{
    use BelongsToEcole;

    protected $table = 'parents';
    protected $primaryKey = 'IdParent';
    public $timestamps = false;

    protected $fillable = [
        'ecole_id',
        'NomParent',
        'PrenomParent',
        'SexeParent',
        'TelephoneParent',
        'EmailParent',
        'ProfessionParent',
        'AdresseParent',
        'MaisonParent',
        'Quartier',
        'Ville',
        'RevenuMensuel',
        'Etat',
    ];

    public function apprenants()
    {
        return $this->belongsToMany(Apprenant::class, 'famille', 'IdParent', 'IdApprenant');
    }
}
