<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class RecuController extends Controller
{
    public function telecharger($id)
    {
        $reservation = Reservation::with(['salle', 'user'])->findOrFail($id);

        // Sécurité : seul le propriétaire ou l'admin peut télécharger
        if ($reservation->user_id !== Auth::id() && Auth::user()->type !== 'administrateur') {
            abort(403, 'Accès non autorisé.');
        }

        $pdf = Pdf::loadView('pdfs.reservation', [
            'reservation' => $reservation
        ]);

        return $pdf->download('recu-reservation-' . $reservation->id . '.pdf');
    }
}