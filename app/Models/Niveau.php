<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class Niveau extends Model
{
    use BelongsToEcole;

    protected $table = 'niveaux';
    protected $primaryKey = 'IdNiveau';
    public $timestamps = false;

    protected $fillable = [
        'ecole_id',
        'Code',
        'Libelle',
        'idcycle',
        'Ordre',
        'actif',
    ];

    public function cycle()
    {
        return $this->belongsTo(Cycle::class, 'idcycle', 'idcycle');
    }

    public function classes()
    {
        return $this->hasMany(Classe::class, 'IdNiveau', 'IdNiveau');
    }

    public function montantFrais()
    {
        return $this->hasMany(MontantFrais::class, 'IdNiveau', 'IdNiveau');
    }

    public function tranches()
    {
        return $this->hasMany(Tranche::class, 'IdNiveau', 'IdNiveau');
    }
}
