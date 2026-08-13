<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Salle;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'salle_id'    => 'required|exists:salles,id',
            'date_debut'  => 'required|date|after_or_equal:today',
            'date_fin'    => 'required|date|after_or_equal:date_debut',
            'heure_debut' => 'required',
            'heure_fin'   => 'required',
        ]);

        // Vérifier les conflits de dates
        $conflit = Reservation::where('salle_id', $request->salle_id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('date_debut', [$request->date_debut, $request->date_fin])
                      ->orWhereBetween('date_fin', [$request->date_debut, $request->date_fin])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('date_debut', '<=', $request->date_debut)
                            ->where('date_fin', '>=', $request->date_fin);
                      });
            })
            ->where('statut', '!=', 'annulee')
            ->exists();

        if ($conflit) {
            return back()->withErrors([
                'message' => 'Cette salle est déjà réservée pour ces dates.'
            ]);
        }

        // Calcul du montant total et de l'acompte (50%)
        $salle = Salle::find($request->salle_id);
        $debut = new \DateTime($request->date_debut . ' ' . $request->heure_debut);
        $fin   = new \DateTime($request->date_fin . ' ' . $request->heure_fin);
        $diff  = $debut->diff($fin);
        $heures = $diff->h + ($diff->days * 24);
        $montant_total = $heures * $salle->prix_par_heure;
        $acompte = $montant_total * 0.5;

        $reservation = Reservation::create([
            'salle_id'             => $request->salle_id,
            'user_id'              => Auth::id(),
            'date_debut'           => $request->date_debut,
            'date_fin'             => $request->date_fin,
            'heure_debut'          => $request->heure_debut,
            'heure_fin'            => $request->heure_fin,
            'montant_total'        => $montant_total,
            'acompte'              => $acompte,
            'statut'               => 'en_attente',
            'remboursement_statut' => 'non_applicable',
        ]);

        return redirect()->route('paiement.index', $reservation->id);
    }

    public function confirmation($id)
    {
        $reservation = Reservation::with(['salle', 'user'])->findOrFail($id);
        return Inertia::render('Reservations/Confirmation', [
            'reservation' => $reservation
        ]);
    }

    public function annuler($id)
    {
        $reservation = Reservation::where('user_id', Auth::id())->findOrFail($id);

        // Vérifier que la réservation n'est pas déjà annulée
        if ($reservation->statut === 'annulee') {
            return back()->withErrors(['message' => 'Cette réservation est déjà annulée.']);
        }

        // Vérifier le délai de 7 jours
        $joursEcoules = $reservation->created_at->diffInDays(now());
        if ($joursEcoules > 7) {
            return back()->withErrors([
                'message' => 'Annulation impossible. Le délai de 7 jours suivant votre réservation est dépassé.'
            ]);
        }

        // Déterminer si un remboursement est nécessaire
        $remboursement = $reservation->statut === 'payee' ? 'en_attente' : 'non_applicable';

        $reservation->update([
            'statut'               => 'annulee',
            'remboursement_statut' => $remboursement,
        ]);

        $message = 'Réservation annulée avec succès.';
        if ($remboursement === 'en_attente') {
            $message .= ' Votre remboursement de ' . number_format($reservation->acompte, 0, ',', ' ') . ' FCFA sera effectué sous 48h.';
        }

        return back()->with('success', $message);
    }
    public function payerSurPlace(Request $request)
{
    $request->validate([
        'salle_id'    => 'required|exists:salles,id',
        'date_debut'  => 'required|date|after_or_equal:today',
        'date_fin'    => 'required|date|after_or_equal:date_debut',
        'heure_debut' => 'required',
        'heure_fin'   => 'required',
    ]);

    // Vérifier les conflits de dates
    $conflit = Reservation::where('salle_id', $request->salle_id)
        ->where(function ($query) use ($request) {
            $query->whereBetween('date_debut', [$request->date_debut, $request->date_fin])
                  ->orWhereBetween('date_fin', [$request->date_debut, $request->date_fin])
                  ->orWhere(function ($q) use ($request) {
                      $q->where('date_debut', '<=', $request->date_debut)
                        ->where('date_fin', '>=', $request->date_fin);
                  });
        })
        ->whereNotIn('statut', ['annulee'])
        ->exists();

    if ($conflit) {
        return back()->withErrors([
            'message' => 'Cette salle est déjà réservée pour ces dates.'
        ]);
    }

    // Calcul du montant
    $salle = Salle::find($request->salle_id);
    $debut = new \DateTime($request->date_debut . ' ' . $request->heure_debut);
    $fin   = new \DateTime($request->date_fin . ' ' . $request->heure_fin);
    $diff  = $debut->diff($fin);
    $heures = $diff->h + ($diff->days * 24);
    $montant_total = $heures * $salle->prix_par_heure;

    $reservation = Reservation::create([
        'salle_id'             => $request->salle_id,
        'user_id'              => Auth::id(),
        'date_debut'           => $request->date_debut,
        'date_fin'             => $request->date_fin,
        'heure_debut'          => $request->heure_debut,
        'heure_fin'            => $request->heure_fin,
        'montant_total'        => $montant_total,
        'acompte'              => 0,
        'statut'               => 'payer_sur_place',
        'remboursement_statut' => 'non_applicable',
    ]);

    return redirect()->route('reservations.confirmation', $reservation->id)
        ->with('success', 'Réservation enregistrée ! Veuillez régler le montant total sur place dans les 24h.');
}
    public function confirmer($id)
{
    $reservation = Reservation::findOrFail($id);

    $reservation->update([
        'statut' => 'confirmee',
    ]);

    return back()->with('success', 'Réservation confirmée avec succès !');
}

public function rembourser($id)
{
    $reservation = Reservation::findOrFail($id);

    $reservation->update([
        'remboursement_statut' => 'effectue',
    ]);

    return back()->with('success', 'Remboursement marqué comme effectué !');
}

}
