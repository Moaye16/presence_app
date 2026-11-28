<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $fillable =[
        'matricule',
        'nom',
        'prenom',
        'email',
        'telephone'
    ];

    // Etudiant.php
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
