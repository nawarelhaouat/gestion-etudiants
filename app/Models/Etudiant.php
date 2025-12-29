<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    use HasFactory;

    // Autoriser le "mass assignment" pour ces colonnes
    protected $fillable = [
        'appoge',
        'nom',
        'prenom',
        'email',
        'tel',
        'profile_photo'
    ];
}
