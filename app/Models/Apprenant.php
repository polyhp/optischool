<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\BelongsToEcole;

class Apprenant extends Model
{
    use BelongsToEcole;

    protected $table = 'apprenants';
    protected $primaryKey = 'IdApprenant';
    public $timestamps = false;

    protected $fillable = [
        'NomApprenant',
        'PrenomApprenant',
        'SexeApprenant',
        'DateNaisApprenant',
        'IdParent',
    ];

    public function parent()
    {
        return $this->belongsToMany(ParentModel::class, 'famille', 'IdApprenant', 'IdParent');
    }

    public function inscriptions()
    {
        return $this->hasMany(Inscription::class, 'IdApprenant', 'IdApprenant');
    }
}
