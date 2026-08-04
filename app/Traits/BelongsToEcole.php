<?php

namespace App\Traits;

use App\Models\Ecole;
use App\Scopes\EcoleScope;
use Illuminate\Support\Facades\Auth;

trait BelongsToEcole
{
    /**
     * Boot the belongs to ecole trait for a model.
     */
    public static function bootBelongsToEcole()
    {
        static::addGlobalScope(new EcoleScope);

        static::creating(function ($model) {
            if (Auth::hasUser() && Auth::user()->ecole_id) {
                $model->ecole_id = Auth::user()->ecole_id;
            }
        });
    }

    /**
     * Get the ecole that owns the model.
     */
    public function ecole()
    {
        return $this->belongsTo(Ecole::class, 'ecole_id');
    }
}
