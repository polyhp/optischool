<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use App\Traits\BelongsToEcole;

#[Fillable(['name', 'email', 'password', 'ecole_id', 'role', 'employe_id', 'parent_id', 'username', 'activation_token', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, BelongsToEcole;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the school of this user.
     */
    public function ecole()
    {
        return $this->belongsTo(Ecole::class, 'ecole_id');
    }

    /**
     * Get the parent of this user.
     */
    public function parent()
    {
        return $this->belongsTo(ParentModel::class, 'parent_id', 'IdParent');
    }

    /**
     * Get the employee profile linked to this user.
     */
    public function employe()
    {
        return $this->belongsTo(Employe::class, 'employe_id', 'idemploye');
    }
}
