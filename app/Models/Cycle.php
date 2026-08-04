<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cycle extends Model
{
    protected $table = 'cycle';
    protected $primaryKey = 'idcycle';
    public $timestamps = false;

    protected $fillable = [
        'ecole_id',
        'cycle',
    ];

    /**
     * Boot the model.
     */
    protected static function booted()
    {
        static::addGlobalScope('ecole_or_global', function ($builder) {
            if (\Illuminate\Support\Facades\Auth::hasUser() && \Illuminate\Support\Facades\Auth::user()->ecole_id) {
                $ecoleId = \Illuminate\Support\Facades\Auth::user()->ecole_id;
                $builder->where(function ($query) use ($ecoleId) {
                    $query->where('cycle.ecole_id', $ecoleId)
                          ->orWhereNull('cycle.ecole_id');
                });
            }
        });

        static::creating(function ($model) {
            if (\Illuminate\Support\Facades\Auth::hasUser() && \Illuminate\Support\Facades\Auth::user()->ecole_id) {
                $model->ecole_id = \Illuminate\Support\Facades\Auth::user()->ecole_id;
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
