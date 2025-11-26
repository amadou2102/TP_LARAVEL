<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Etudiant extends Model
{
    protected $fillable = [
        'nom', 'email', 'date_naissance', 'filiere_id'
    ];

    
    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }
}