<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
     protected $table = 'consultations';

    protected $fillable = [
        'rendez_vous_id',
        'diagnostic',
        'traitement',
        'observation'
    ];
}
