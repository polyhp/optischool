<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterielItemEvent extends Model
{
    public $timestamps = false;

    protected $table = 'materiel_item_events';

    protected $fillable = [
        'item_id',
        'type',
        'employe_id',
        'etat_physique',
        'responsable',
        'commentaire',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function item()
    {
        return $this->belongsTo(MaterielItem::class, 'item_id');
    }

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'employe_id', 'idemploye');
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'creation' => 'Création',
            'affectation' => 'Affectation',
            'retour' => 'Retour',
            'maintenance' => 'Maintenance',
            'defectueux' => 'Déclaration défectueux',
            'reforme' => 'Réforme',
            'deplacement' => 'Déplacement',
            default => ucfirst($this->type),
        };
    }
}
