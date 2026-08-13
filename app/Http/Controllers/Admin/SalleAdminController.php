<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SalleAdminController extends Controller
{
    public function create()
    {
        return Inertia::render('Admin/Salles/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'capacite' => 'required|integer|min:1',
            'prix_par_heure' => 'required|numeric|min:0',
            'quartier' => 'required|string|max:255',
            'description' => 'nullable|string',
            'equipements' => 'nullable|string',
            'image_principale' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('image_principale')) {
            $path = $request->file('image_principale')->store('salles', 'public');
            $validated['image_principale'] = '/storage/' . $path;
        }

        $validated['est_disponible'] = true;

        Salle::create($validated);

        return redirect()->route('salles.index')->with('success', 'Salle créée avec succès !');
    }
    public function reservations()
{
    $reservations = \App\Models\Reservation::with(['salle', 'user'])
        ->orderBy('created_at', 'desc')
        ->paginate(20);

    return Inertia::render('Admin/Reservations', [
        'reservations' => $reservations
    ]);
}

public function gerer()
{
    $salles = \App\Models\Salle::orderBy('created_at', 'desc')->get();
    return Inertia::render('Admin/Salles/Gerer', [
        'salles' => $salles
    ]);
}

public function toggleDisponibilite($id)
{
    $salle = \App\Models\Salle::findOrFail($id);
    $salle->update(['est_disponible' => !$salle->est_disponible]);
    return back()->with('success', 'Statut mis à jour.');
}

public function destroy($id)
{
    \App\Models\Salle::findOrFail($id)->delete();
    return back()->with('success', 'Salle supprimée.');
}
}