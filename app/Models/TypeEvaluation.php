<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeEvaluation extends Model
{
    protected $table = 'type_evaluation';
    protected $primaryKey = 'id_type_evaluation';
    public $timestamps = false;

    protected $fillable = [
        'libelle_type_evaluation',
        'cycles',
        'type',
        'ecole_id',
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
                    $query->where('type_evaluation.ecole_id', $ecoleId)
                          ->orWhereNull('type_evaluation.ecole_id');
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
