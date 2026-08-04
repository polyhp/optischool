<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    use BelongsToEcole;

    protected $table = 'cours';
    protected $primaryKey = 'idcours';
    public $timestamps = false;

    protected $fillable = [
        'libellecours',
    ];
}
