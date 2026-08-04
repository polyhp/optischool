<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class Direction extends Model
{
    use BelongsToEcole;

    protected $table = 'direction';
    protected $primaryKey = 'iddirection';
    public $timestamps = false;

    protected $fillable = [
        'libelledirection',
    ];
}
