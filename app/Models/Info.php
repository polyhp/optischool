<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class Info extends Model
{
    use BelongsToEcole;

    protected $table = 'infos';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'nom',
        'indicatif',
        'tel1',
        'tel2',
        'nameggla',
        'telggla',
        'email',
        'adresse',
        'num_auto',
        'logo',
        'site',
        'devise',
    ];
}
