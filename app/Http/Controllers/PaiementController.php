<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Twilio\Rest\Client;

class PaiementController extends Controller
{
    public function index($reservationId)
    {
        $reservation = Reservation::with(['salle', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($reservationId);

        return Inertia::render('Paiement/Index', [
            'reservation' => $reservation
        ]);
    }

    public function process(Request $request)
    {
        $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'operateur'      => 'required|in:mtn,orange',
            'telephone'      => 'required|string|max:15',
        ]);

        $reservation = Reservation::with(['salle', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($request->reservation_id);

        $transactionId = 'TXN-' . time() . '-' . $reservation->id;

        $reservation->update([
            'statut'         => 'payee',
            'transaction_id' => $transactionId
        ]);

        $this->envoyerNotificationWhatsApp($reservation, $request->telephone);

        return redirect()->route('reservations.confirmation', $reservation->id)
            ->with('success', 'Paiement effectué avec succès !');
    }

    private function envoyerNotificationWhatsApp($reservation, $telephone)
    {
        try {
            $sid   = env('TWILIO_SID');
            $token = env('TWILIO_AUTH_TOKEN');
            $from  = env('TWILIO_WHATSAPP_FROM');

            if (!$sid || !$token) return;

            $client = new Client($sid, $token);

            $numero = preg_replace('/[^0-9]/', '', $telephone);
            if (substr($numero, 0, 3) !== '237') {
                $numero = '237' . $numero;
            }

            $message = "🏢 *Élite Offices*\n\n"
                . "✅ Réservation confirmée !\n\n"
                . "📍 Salle : " . $reservation->salle->nom . "\n"
                . "📅 Du : " . $reservation->date_debut . "\n"
                . "📅 Au : " . $reservation->date_fin . "\n"
                . "🕒 Heures : " . $reservation->heure_debut . " - " . $reservation->heure_fin . "\n\n"
                . "💰 Montant total : " . number_format($reservation->montant_total, 0, ',', ' ') . " FCFA\n"
                . "✅ Acompte payé (50%) : " . number_format($reservation->acompte, 0, ',', ' ') . " FCFA\n"
                . "⏳ Solde restant : " . number_format($reservation->montant_total - $reservation->acompte, 0, ',', ' ') . " FCFA (à régler sur place)\n\n"
                . "Merci pour votre confiance !";

            $client->messages->create(
                'whatsapp:+' . $numero,
                ['from' => $from, 'body' => $message]
            );
        } catch (\Exception $e) {
            \Log::error('Erreur envoi WhatsApp : ' . $e->getMessage());
        }
    }
}