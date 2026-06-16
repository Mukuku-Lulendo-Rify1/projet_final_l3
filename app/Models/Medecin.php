<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medecin extends Model
{
      protected $table = 'medecins';

    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'email',
        'specialite_id'
    ];
}
