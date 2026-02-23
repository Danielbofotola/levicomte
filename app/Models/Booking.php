<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'fullname',
        'phone',
        'date',
        'heure_debut',
        'heure_fin',
        'parcours',
        'adults',
        'nb_jours',
        'total_price',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string,string>
     */
    protected $casts = [
        'date' => 'date',
        'heure_debut' => 'datetime:H:i',
        'heure_fin' => 'datetime:H:i',
        'adults' => 'integer',
        'nb_jours' => 'integer',
        'total_price' => 'decimal:2',
    ];
}
