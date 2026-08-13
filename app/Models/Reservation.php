<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'salle_id',
        'user_id',
        'date_debut',
        'date_fin',
        'heure_debut',
        'heure_fin',
        'montant_total',
        'acompte',
        'remboursement_statut',
        'transaction_id',
        'statut',
    ];

    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}