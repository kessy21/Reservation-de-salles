<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use App\Models\Reservation;
use Inertia\Inertia;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    public function index(Request $request)
    {
        $query = Salle::query()->where('est_disponible', true);

        if ($request->filled('quartier')) {
            $query->where('quartier', 'LIKE', '%' . $request->quartier . '%');
        }
        if ($request->filled('prix_max') && $request->prix_max > 0) {
            $query->where('prix_par_heure', '<=', $request->prix_max / 8);
        }
        if ($request->filled('capacite_range')) {
            $range = $request->capacite_range;
            if ($range === '1-10') {
                $query->whereBetween('capacite', [1, 10]);
            } elseif ($range === '10-50') {
                $query->whereBetween('capacite', [10, 50]);
            } elseif ($range === '50-100') {
                $query->whereBetween('capacite', [50, 100]);
            } elseif ($range === '100+') {
                $query->where('capacite', '>=', 100);
            }
        }
        if ($request->has('groupe_electrogene') && $request->groupe_electrogene) {
            $query->where('equipements', 'LIKE', '%Groupe Électrogène%');
        }
        if ($request->filled('equipements')) {
            foreach ((array) $request->equipements as $equip) {
                $query->where('equipements', 'LIKE', '%' . $equip . '%');
            }
        }

        $salles = $query->get();
        $quartiers = Salle::distinct()->pluck('quartier');

        return Inertia::render('Salles/Index', [
            'salles' => $salles,
            'quartiers' => $quartiers,
            'filtres' => $request->all()
        ]);
    }

    public function show($id)
{
    $salle = Salle::findOrFail($id);
    
    $messages = $salle->messages()
        ->with(['user', 'admin'])
        ->orderBy('created_at', 'asc')
        ->get();

    // Récupérer les réservations futures pour afficher les indisponibilités
    $reservations = $salle->reservations()
        ->whereNotIn('statut', ['annulee'])
        ->where('date_fin', '>=', now()->toDateString())
        ->select('date_debut', 'date_fin', 'heure_debut', 'heure_fin', 'statut')
        ->orderBy('date_debut', 'asc')
        ->get();

    return Inertia::render('Salles/Show', [
        'salle'        => $salle,
        'messages'     => $messages,
        'reservations' => $reservations,
    ]);
}
    public function disponibilite(Request $request, $id)
    {
        $salle = Salle::findOrFail($id);

        $conflit = Reservation::where('salle_id', $id)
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

        $montant_total = 0;
        if (!$conflit && $request->filled('date_debut') && $request->filled('date_fin')) {
            $debut = new \DateTime($request->date_debut . ' ' . ($request->heure_debut ?? '08:00'));
            $fin = new \DateTime($request->date_fin . ' ' . ($request->heure_fin ?? '17:00'));
            $diff = $debut->diff($fin);
            $heures = $diff->h + ($diff->days * 24);
            $montant_total = $heures * $salle->prix_par_heure;
        }

        return response()->json([
            'disponible' => !$conflit,
            'message' => $conflit ? 'Cette salle est déjà réservée pour ces dates.' : 'Salle disponible !',
            'montant_total' => $montant_total
        ]);
    }
}