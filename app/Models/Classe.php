<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    use BelongsToEcole;

    protected $table = 'classes';
    protected $primaryKey = 'IdClasse';
    public $timestamps = false;

    protected $fillable = [
        'LibelleClasse',
        'IdNiveau',
    ];

    public function niveau()
    {
        return $this->belongsTo(Niveau::class, 'IdNiveau', 'IdNiveau');
    }

    public function inscriptions()
    {
        return $this->hasMany(Inscription::class, 'IdClasse', 'IdClasse');
    }
}
