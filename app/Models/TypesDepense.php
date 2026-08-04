<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class TypesDepense extends Model
{
    use BelongsToEcole;

    protected $table = 'typesdepense';
    protected $primaryKey = 'idtypedepense';
    public $timestamps = false;

    protected $fillable = [
        'libelletypedepense',
    ];
}
