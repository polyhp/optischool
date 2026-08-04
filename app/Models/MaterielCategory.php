<?php

namespace App\Models;

use App\Traits\BelongsToEcole;
use Illuminate\Database\Eloquent\Model;

class MaterielCategory extends Model
{
    use BelongsToEcole;

    protected $table = 'materiel_categories';

    protected $fillable = [
        'parent_id',
        'libelle',
        'code',
        'description',
    ];

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function subcategories()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function items()
    {
        return $this->hasMany(MaterielItem::class, 'subcategory_id');
    }

    public function isSubcategory(): bool
    {
        return $this->parent_id !== null;
    }

    public function fullCodePrefix(): string
    {
        if ($this->isSubcategory() && $this->parent) {
            return strtolower($this->parent->code . '/' . $this->code);
        }

        return strtolower($this->code);
    }
}
