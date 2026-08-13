<?php

namespace Database\Seeders;

use App\Models\Salle;
use Illuminate\Database\Seeder;

class SalleSeeder extends Seeder
{
    public function run(): void
    {
        Salle::create([
            'nom' => 'Salle DIBAMBA',
            'capacite' => 40,
            'prix_par_heure' => round(250000 / 8),
            'quartier' => 'Akwa',
            'description' => 'Salle de conférence VIP, idéale pour vos réunions de direction. Capacité de 18 places VIP ou 40 places classique.',
            'equipements' => 'Wi-Fi Haut Débit, Climatisation, Groupe Électrogène, Vidéoprojecteur, Accès handicapés',
            'image_principale' => '/images/salles/dibamba.jpeg',
            'est_disponible' => true,
        ]);

        Salle::create([
            'nom' => 'Salle MENOUA',
            'capacite' => 165,
            'prix_par_heure' => round(750000 / 8),
            'quartier' => 'Akwa',
            'description' => 'Grande salle de conférence pour séminaires et grands événements. 165 places sans tables, 110 avec tables.',
            'equipements' => 'Wi-Fi Haut Débit, Climatisation, Groupe Électrogène, Vidéoprojecteur, Sonorisation, Accès handicapés',
            'image_principale' => '/images/salles/menoua.jpeg',
            'est_disponible' => true,
        ]);

        Salle::create([
            'nom' => 'Salle NYONG',
            'capacite' => 250,
            'prix_par_heure' => round(900000 / 8),
            'quartier' => 'Akwa',
            'description' => 'Notre plus grande salle de conférence, jusqu\'à 250 places. Idéale pour vos grands événements et galas.',
            'equipements' => 'Wi-Fi Haut Débit, Climatisation, Groupe Électrogène, Vidéoprojecteur, Sonorisation, Accès handicapés',
            'image_principale' => '/images/salles/nyong.jpeg',
            'est_disponible' => true,
        ]);

        Salle::create([
            'nom' => 'Salle NYONG ANNEXE',
            'capacite' => 40,
            'prix_par_heure' => round(250000 / 8),
            'quartier' => 'Akwa',
            'description' => 'Espace compact et fonctionnel pour réunions de direction, entretiens et formations restreintes.',
            'equipements' => 'Wi-Fi Haut Débit, Climatisation, Groupe Électrogène, Vidéoprojecteur, Accès handicapés',
            'image_principale' => '/images/salles/nyongannexe.jpeg',
            'est_disponible' => true,
        ]);

        Salle::create([
            'nom' => 'Salle LILAS',
            'capacite' => 12,
            'prix_par_heure' => round(100000 / 8),
            'quartier' => 'Akwa',
            'description' => 'Petite salle intime pour réunions d\'équipe restreintes et entretiens, jusqu\'à 12 personnes.',
            'equipements' => 'Wi-Fi Haut Débit, Climatisation, Vidéoprojecteur, Accès handicapés',
            'image_principale' => '/images/salles/lila.jpeg',
            'est_disponible' => true,
        ]);

        Salle::create([
            'nom' => 'Salle Principale (La Table de l\'Élite)',
            'capacite' => 150,
            'prix_par_heure' => 25000,
            'quartier' => 'Akwa',
            'description' => 'Espace événementiel pour privatisations, cocktails et réceptions, jusqu\'à 150 personnes debout.',
            'equipements' => 'Sonorisation professionnelle, Éclairage d\'ambiance, Personnel dédié',
            'image_principale' => '/images/salles/principale.jpeg',
            'est_disponible' => true,
        ]);

        Salle::create([
            'nom' => 'Terrasse Privée',
            'capacite' => 80,
            'prix_par_heure' => 20000,
            'quartier' => 'Akwa',
            'description' => 'Cadre extérieur avec éclairage lounge, idéal pour cocktails d\'entreprise et célébrations privées.',
            'equipements' => 'Éclairage lounge, Espace extérieur',
            'image_principale' => '/images/salles/terasse1.jpg',
            'est_disponible' => true,
        ]);
    }
}