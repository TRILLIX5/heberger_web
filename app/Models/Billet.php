<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Billet extends Model
{
    protected $fillable = [
    'nom_participant',
    'nom_evenement',
    'date_evenement',
    'lieu',
    'numero_billet'
];
}
