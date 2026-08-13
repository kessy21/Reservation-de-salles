<?php

use App\Http\Controllers\SalleController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\RecuController;

// Page d'accueil
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'quartiers' => \App\Models\Salle::distinct()->pluck('quartier'),
        'stats' => [
            'total_salles' => \App\Models\Salle::where('est_disponible', true)->count(),
        ]
    ]);
})->name('home');

// Salles (publiques)
Route::get('/salles', [SalleController::class, 'index'])->name('salles.index');
Route::get('/salles/{id}', [SalleController::class, 'show'])->name('salles.show');
Route::get('/salles/{id}/disponibilite', [SalleController::class, 'disponibilite'])->name('salles.disponibilite');

// Routes protégées (utilisateur connecté)
Route::middleware(['auth'])->group(function () {
    
Route::post('/reservations/{id}/confirmer', [ReservationController::class, 'confirmer'])->name('reservations.confirmer');
Route::post('/reservations/{id}/rembourser', [ReservationController::class, 'rembourser'])->name('reservations.rembourser');    
Route::post('/reservations/payer-sur-place', [ReservationController::class, 'payerSurPlace'])->name('reservations.payerSurPlace');
Route::get('/admin/salles/gerer', [\App\Http\Controllers\Admin\SalleAdminController::class, 'gerer'])->name('admin.salles.gerer');
Route::post('/admin/salles/{id}/toggle', [\App\Http\Controllers\Admin\SalleAdminController::class, 'toggleDisponibilite'])->name('admin.salles.toggle');
Route::delete('/admin/salles/{id}', [\App\Http\Controllers\Admin\SalleAdminController::class, 'destroy'])->name('admin.salles.destroy');

Route::get('/admin/reservations', [\App\Http\Controllers\Admin\SalleAdminController::class, 'reservations'])->name('admin.reservations');

// Administration des salles
Route::get('/admin/salles/create', [\App\Http\Controllers\Admin\SalleAdminController::class, 'create'])->name('admin.salles.create');
Route::post('/admin/salles', [\App\Http\Controllers\Admin\SalleAdminController::class, 'store'])->name('admin.salles.store');
Route::get('/recu/{id}/telecharger', [RecuController::class, 'telecharger'])->name('recu.telecharger');
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Réservations
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/reservations/confirmation/{id}', [ReservationController::class, 'confirmation'])->name('reservations.confirmation');
    Route::post('/reservations/{id}/annuler', [ReservationController::class, 'annuler'])->name('reservations.annuler');

    // Messages
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::post('/messages/salle/{salleId}', [MessageController::class, 'send'])->name('messages.send');
    Route::post('/messages/salle/{salleId}/repondre', [MessageController::class, 'repondre'])->name('messages.repondre');
    Route::get('/messages/salle/{salleId}', [MessageController::class, 'getMessages'])->name('messages.getMessages');
    // Paiement
Route::get('/paiement/{reservationId}', [PaiementController::class, 'index'])->name('paiement.index');
Route::post('/paiement/process', [PaiementController::class, 'process'])->name('paiement.process');
});

require __DIR__.'/auth.php';