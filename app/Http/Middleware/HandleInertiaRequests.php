<?php

namespace App\Http\Middleware;

use App\Models\Message;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user = $request->user();
        $nonLus = 0;

        if ($user) {
            if ($user->type === 'administrateur') {
                // Messages non lus des clients pour l'admin
                $nonLus = Message::where('expediteur', 'client')
                    ->where('est_lu', false)
                    ->count();
            } else {
                // Messages non lus de l'admin pour le client
                $nonLus = Message::where('expediteur', 'administrateur')
                    ->whereHas('salle', function($q) use ($user) {
                        $q->whereHas('messages', function($q2) use ($user) {
                            $q2->where('user_id', $user->id);
                        });
                    })
                    ->where('est_lu', false)
                    ->count();
            }
        }

        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $user,
            ],
            'flash' => [
                'success' => session('success'),
                'error'   => session('error'),
            ],
            'messagesNonLus' => $nonLus,
        ]);
    }
}