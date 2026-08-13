<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Salle;
use App\Models\Message;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->type === 'administrateur') {
            $stats = [
                        'total_salles'        => Salle::count(),
                        'total_reservations'  => Reservation::count(),
                        'reservations_ce_mois' => Reservation::whereMonth('created_at', now()->month)->count(),
                        'reservations_attente' => Reservation::where('statut', 'en_attente')->count(),
                        'payer_sur_place'     => Reservation::where('statut', 'payer_sur_place')->count(),
                        'messages_non_lus'    => Message::where('expediteur', 'client')->where('est_lu', false)->count(),
                        'chiffre_affaires'    => Reservation::whereIn('statut', ['payee', 'confirmee'])->sum('montant_total'),
            ];
            $reservations = Reservation::with(['salle', 'user'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            return Inertia::render('Dashboard/Admin', [
                'stats' => $stats,
                'reservations' => $reservations
            ]);
        }

        $reservations = Reservation::with('salle')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Dashboard/Client', [
            'reservations' => $reservations
        ]);
    }
}