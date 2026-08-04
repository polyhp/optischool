<?php

namespace App\Models;

use App\Traits\BelongsToEcole;
use Illuminate\Database\Eloquent\Model;

class MaterielMovement extends Model
{
    use BelongsToEcole;

    protected $table = 'materiel_movements';
    protected $fillable = [
        'materiel_id',
        'type',
        'quantite',
        'responsable',
        'destinataire',
        'commentaire',
    ];

    public function materiel()
    {
        return $this->belongsTo(Materiel::class, 'materiel_id', 'id');
    }
}
