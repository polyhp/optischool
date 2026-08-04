<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class Presence extends Model
{
    use BelongsToEcole;

    protected $table = 'presences';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id_inscription',
        'date',
        'matin',
        'soir',
        'motif_matin',
        'motif_soir',
    ];

    public function inscription()
    {
        return $this->belongsTo(Inscription::class, 'id_inscription', 'IdInscription');
    }
}
