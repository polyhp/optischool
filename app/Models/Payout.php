<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\BelongsToEcole;

class Payout extends Model
{
    use BelongsToEcole;

    protected $table = 'payouts';

    protected $fillable = [
        'ecole_id',
        'amount',
        'phone_number',
        'mode',
        'status',
        'fedapay_payout_id',
        'error_message',
    ];

    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class, 'ecole_id');
    }
}
