<?php

namespace App\Models;

use App\Traits\BelongsToEcole;
use Illuminate\Database\Eloquent\Model;

class MaterielItem extends Model
{
    use BelongsToEcole;

    protected $table = 'materiel_items';

    protected $fillable = [
        'subcategory_id',
        'code',
        'numero',
        'designation',
        'date_acquisition',
        'duree_vie_mois',
        'date_fin_vie',
        'etat',
        'etat_physique',
        'employe_id',
        'localisation',
        'notes',
    ];

    protected $casts = [
        'date_acquisition' => 'date',
        'date_fin_vie' => 'date',
    ];

    public function subcategory()
    {
        return $this->belongsTo(MaterielCategory::class, 'subcategory_id');
    }

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'employe_id', 'idemploye');
    }

    public function events()
    {
        return $this->hasMany(MaterielItemEvent::class, 'item_id')->orderByDesc('created_at');
    }

    public function isLifeExpired(): bool
    {
        return $this->date_fin_vie && $this->date_fin_vie->isPast();
    }

    public function etatLabel(): string
    {
        return match ($this->etat) {
            'disponible' => 'Disponible',
            'affecte' => 'Affecté',
            'en_maintenance' => 'En maintenance',
            'defectueux' => 'Défectueux',
            'reforme' => 'Réformé',
            default => ucfirst($this->etat),
        };
    }

    public function getSurvivalDuration(): string
    {
        if (!$this->date_acquisition) {
            return 'Non renseignée';
        }

        $start = \Carbon\Carbon::parse($this->date_acquisition);
        $end = \Carbon\Carbon::now();

        if (in_array($this->etat, ['reforme', 'defectueux'])) {
            $lastEvent = $this->events()
                ->whereIn('type', ['reforme', 'defectueux'])
                ->latest('id')
                ->first();

            if ($lastEvent && $lastEvent->created_at) {
                $end = \Carbon\Carbon::parse($lastEvent->created_at);
            } else {
                $end = $this->updated_at ? \Carbon\Carbon::parse($this->updated_at) : \Carbon\Carbon::now();
            }
        }

        $diff = $start->diff($end);

        $parts = [];
        if ($diff->y > 0) {
            $parts[] = $diff->y . ' ' . ($diff->y > 1 ? 'ans' : 'an');
        }
        if ($diff->m > 0) {
            $parts[] = $diff->m . ' mois';
        }
        if ($diff->d > 0 || empty($parts)) {
            $parts[] = $diff->d . ' ' . ($diff->d > 1 ? 'jours' : 'jour');
        }

        return implode(', ', $parts);
    }
}
