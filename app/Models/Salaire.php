<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class Salaire extends Model
{
    use BelongsToEcole;

    protected $table = 'salaire';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'idemploye',
        'montant',
    ];

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'idemploye', 'idemploye');
    }
}
