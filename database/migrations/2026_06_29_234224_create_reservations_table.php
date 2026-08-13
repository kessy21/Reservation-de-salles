<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salle_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->time('heure_debut');
            $table->time('heure_fin');
            $table->decimal('montant_total', 10, 2);
            $table->decimal('acompte', 10, 2)->default(0);
            $table->enum('remboursement_statut', ['non_applicable', 'en_attente', 'effectue'])->default('non_applicable');
            $table->string('transaction_id')->nullable();
            $table->enum('statut', ['en_attente', 'payee', 'payer_sur_place', 'confirmee', 'annulee'])->default('en_attente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};