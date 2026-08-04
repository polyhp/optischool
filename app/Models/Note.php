<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use BelongsToEcole;

    protected $table = 'notes';
    protected $primaryKey = 'id_note';
    public $timestamps = false;

    protected $fillable = [
        'id_type_evaluation',
        'id_inscription',
        'id_classe',
        'id_lecon',
        'note',
        'date_note',
        'idtempdetail',
    ];

    public function typeEvaluation()
    {
        return $this->belongsTo(TypeEvaluation::class, 'id_type_evaluation', 'id_type_evaluation');
    }

    public function inscription()
    {
        return $this->belongsTo(Inscription::class, 'id_inscription', 'IdInscription');
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class, 'id_classe', 'IdClasse');
    }

    public function lecon()
    {
        return $this->belongsTo(Lecon::class, 'id_lecon', 'id_lecon');
    }
}
