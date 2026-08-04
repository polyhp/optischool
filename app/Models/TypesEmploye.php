<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class TypesEmploye extends Model
{
    use BelongsToEcole;

    protected $table = 'typesemploye';
    protected $primaryKey = 'idtypesemploye';
    public $timestamps = false;

    protected $fillable = [
        'libelletypesemploye',
    ];
}
