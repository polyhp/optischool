<?php

namespace App\Models;

use App\Traits\BelongsToEcole;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use BelongsToEcole;

    protected $table = 'settings';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'currentY',
    ];

    protected $casts = [
        'currentY' => 'string',
    ];

    /**
     * Année scolaire active (résolue via le libellé stocké dans currentY).
     */
    public function getCurrentAnneeAttribute(): ?AnneeScolaire
    {
        $libelle = $this->getAttributes()['currentY'] ?? null;

        if (!$libelle) {
            return null;
        }

        if (ctype_digit((string) $libelle)) {
            return AnneeScolaire::find((int) $libelle);
        }

        $query = AnneeScolaire::where('libelle', $libelle);
        if ($this->ecole_id) {
            $query->where('ecole_id', $this->ecole_id);
        }

        return $query->first();
    }
}
