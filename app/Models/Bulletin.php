<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class Bulletin extends Model
{
    use BelongsToEcole;

    protected $table = 'bulletin';
    protected $primaryKey = 'id_bulletin';
    public $timestamps = false;

    protected $fillable = [
        'id_inscription',
        'id_evaluation',
        'appreciation_enseignant',
        'appreciation_directeur',
        'avis_parent',
        'moyenne_generale',
        'total_coef',
        'total_weighted',
        'rang',
        'parent_signed',
        'parent_signed_at',
        'decision_enseignant',
        'avis_enseignant',
    ];

    public function inscription()
    {
        return $this->belongsTo(Inscription::class, 'id_inscription', 'IdInscription');
    }
}
