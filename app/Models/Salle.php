<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'capacite',
        'prix_par_heure',
        'quartier',
        'description',
        'equipements',
        'image_principale',
        'images_360',
        'est_disponible',
    ];

    protected $casts = [
        'images_360' => 'array',
        'prix_par_heure' => 'decimal:2',
        'est_disponible' => 'boolean',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}