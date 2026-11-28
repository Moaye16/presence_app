<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presence extends Model
{
    protected $fillable = [
        'date',
        'etudiant_id',
        'statut'
    ];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }
}
