<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Salle;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
{
    $user = Auth::user();

    if ($user->type === 'administrateur') {
        $salles = Salle::with(['messages' => function ($query) {
            $query->with(['user', 'admin'])->orderBy('created_at', 'asc');
        }])->get();

        // Marquer TOUS les messages clients comme lus dès ouverture de la page
        Message::where('expediteur', 'client')
            ->where('est_lu', false)
            ->update(['est_lu' => true]);

        $nonLus = 0;

        return Inertia::render('Messages/AdminIndex', [
            'salles' => $salles,
            'nonLus' => $nonLus
        ]);
    }

    // Client
    $salles = Salle::whereHas('messages', function ($query) use ($user) {
        $query->where('user_id', $user->id);
    })->with(['messages' => function ($query) use ($user) {
        $query->where(function($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('expediteur', 'administrateur');
        })->with(['user', 'admin'])->orderBy('created_at', 'asc');
    }])->get();

    // Marquer TOUS les messages admin comme lus dès ouverture de la page
    Message::where('expediteur', 'administrateur')
        ->whereHas('salle', function($q) use ($user) {
            $q->whereHas('messages', function($q2) use ($user) {
                $q2->where('user_id', $user->id);
            });
        })
        ->where('est_lu', false)
        ->update(['est_lu' => true]);

    $nonLus = 0;

    return Inertia::render('Messages/Index', [
        'salles' => $salles,
        'nonLus' => $nonLus
    ]);
}


    public function getMessages($salleId)
    {
        $user = Auth::user();
        $salle = Salle::findOrFail($salleId);

        $messages = $salle->messages()
            ->with(['user', 'admin'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Marquer comme lus
        if ($user->type === 'administrateur') {
            Message::where('salle_id', $salleId)
                ->where('expediteur', 'client')
                ->where('est_lu', false)
                ->update(['est_lu' => true]);
        } else {
            Message::where('salle_id', $salleId)
                ->where('expediteur', 'administrateur')
                ->where('est_lu', false)
                ->update(['est_lu' => true]);
        }

        return response()->json($messages);
    }

    public function send(Request $request, $salleId)
    {
        $request->validate([
            'contenu' => 'required|string|max:1000'
        ]);

        $user  = Auth::user();
        $admin = \App\Models\User::where('type', 'administrateur')->first();

        $message = Message::create([
            'salle_id'   => $salleId,
            'user_id'    => $user->id,
            'admin_id'   => $admin?->id,
            'contenu'    => $request->contenu,
            'expediteur' => $user->type === 'administrateur' ? 'administrateur' : 'client',
            'est_lu'     => false,
        ]);

        return back();
    }

    public function repondre(Request $request, $salleId)
    {
        $request->validate([
            'contenu' => 'required|string|max:1000',
            'user_id' => 'required|exists:users,id',
        ]);

        $admin = Auth::user();

        Message::create([
            'salle_id'   => $salleId,
            'user_id'    => $request->user_id,
            'admin_id'   => $admin->id,
            'contenu'    => $request->contenu,
            'expediteur' => 'administrateur',
            'est_lu'     => false,
        ]);

        return back();
    }
}