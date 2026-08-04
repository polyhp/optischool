<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class Depense extends Model
{
    use BelongsToEcole;

    protected $table = 'depenses';
    protected $primaryKey = 'iddepense';
    public $timestamps = false;

    protected $fillable = [
        'iddirection',
        'idtypedepense',
        'libelledepense',
        'montant',
        'AnneeScolaire',
        'concerne',
        'date_depense',
        'beneficiaire',
        'date_saisie',
        'commentaire',
        'piece_jointe',
    ];

    public function direction()
    {
        return $this->belongsTo(Direction::class, 'iddirection', 'iddirection');
    }

    public function typeDepense()
    {
        return $this->belongsTo(TypesDepense::class, 'idtypedepense', 'idtypedepense');
    }

    public function anneeScolaire()
    {
        return $this->belongsTo(AnneeScolaire::class, 'AnneeScolaire', 'IdAnneeScolaire');
    }
}
