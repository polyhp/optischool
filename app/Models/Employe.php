<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    use BelongsToEcole;

    protected $table = 'employes';
    protected $primaryKey = 'idemploye';
    public $timestamps = false;

    protected $fillable = [
        'idtypesemploye',
        'IdClasse',
        'nom',
        'prenom',
        'tel',
        'sexe',
        'adresse',
        'photo',
    ];

    public function typeEmploye()
    {
        return $this->belongsTo(TypesEmploye::class, 'idtypesemploye', 'idtypesemploye');
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class, 'IdClasse', 'IdClasse');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'employe_id', 'idemploye');
    }

    public function salaire()
    {
        return $this->hasOne(Salaire::class, 'idemploye', 'idemploye');
    }
}
