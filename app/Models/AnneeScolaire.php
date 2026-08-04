<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\BelongsToEcole;

class AnneeScolaire extends Model
{
    use BelongsToEcole;

    protected $table = 'anneescolaire';
    protected $primaryKey = 'IdAnneeScolaire';
    public $timestamps = false;

    protected $fillable = [
        'libelle',
        'DateDebut',
        'DateFin',
        'Observation',
    ];
}
