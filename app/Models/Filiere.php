<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Filiere extends Model
{
    protected $fillable = ['nom'];

    /**
     * Une filière a plusieurs étudiants.
     */
    public function etudiants(): HasMany
    {
        return $this->hasMany(Etudiant::class);
    }
}
