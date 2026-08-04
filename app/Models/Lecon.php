<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class Lecon extends Model
{
    use BelongsToEcole;

    protected $table = 'lecon';
    protected $primaryKey = 'id_lecon';
    public $timestamps = false;

    protected $fillable = [
        'id_niveau',
        'idcours',
        'coef',
    ];

    public function niveau()
    {
        return $this->belongsTo(Niveau::class, 'id_niveau', 'IdNiveau');
    }

    public function cours()
    {
        return $this->belongsTo(Cours::class, 'idcours', 'idcours');
    }
}
