<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reçu de réservation - Élite Offices</title>
    <style>
        body { font-family: 'DejaVu Sans', Arial, sans-serif; padding: 40px; color: #333; }
        .header { text-align: center; border-bottom: 3px solid #1a56db; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { color: #1a56db; margin: 0; }
        .header p { color: #666; margin: 5px 0 0; }
        .section { margin-bottom: 25px; }
        .section-title { font-size: 18px; font-weight: bold; border-bottom: 1px solid #ddd; padding-bottom: 8px; margin-bottom: 15px; }
        .row { display: flex; padding: 6px 0; }
        .label { width: 40%; font-weight: bold; }
        .value { width: 60%; }
        .total { background: #f0f7ff; padding: 15px; border-radius: 8px; margin-top: 20px; }
        .total .value { font-size: 24px; color: #1a56db; font-weight: bold; }
        .footer { text-align: center; margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 12px; color: #666; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .badge-payee { background: #d1fae5; color: #065f46; }
        .badge-attente { background: #fef3c7; color: #92400e; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🏢 Élite Offices</h1>
        <p>Centre d'affaires - Douala, Cameroun</p>
    </div>

    <div class="section">
        <div class="section-title">REÇU DE RÉSERVATION</div>
        <div class="row">
            <span class="label">N° de réservation :</span>
            <span class="value">#{{ $reservation->id }}</span>
        </div>
        <div class="row">
            <span class="label">Date d'émission :</span>
            <span class="value">{{ now()->format('d/m/Y à H:i') }}</span>
        </div>
        <div class="row">
            <span class="label">Statut :</span>
            <span class="value">
                <span class="badge badge-{{ $reservation->statut }}">
                    {{ ucfirst($reservation->statut) }}
                </span>
            </span>
        </div>
    </div>

    <div class="section">
        <div class="section-title">CLIENT</div>
        <div class="row">
            <span class="label">Nom complet :</span>
            <span class="value">{{ $reservation->user->prenom }} {{ $reservation->user->nom }}</span>
        </div>
        <div class="row">
            <span class="label">Email :</span>
            <span class="value">{{ $reservation->user->email }}</span>
        </div>
        <div class="row">
            <span class="label">Téléphone :</span>
            <span class="value">{{ $reservation->user->telephone }}</span>
        </div>
    </div>

    <div class="section">
        <div class="section-title">SALLE RÉSERVÉE</div>
        <div class="row">
            <span class="label">Nom :</span>
            <span class="value">{{ $reservation->salle->nom }}</span>
        </div>
        <div class="row">
            <span class="label">Quartier :</span>
            <span class="value">{{ $reservation->salle->quartier }}</span>
        </div>
        <div class="row">
            <span class="label">Capacité :</span>
            <span class="value">{{ $reservation->salle->capacite }} personnes</span>
        </div>
    </div>

    <div class="section">
        <div class="section-title">DÉTAILS DE LA RÉSERVATION</div>
        <div class="row">
            <span class="label">Date de début :</span>
            <span class="value">{{ $reservation->date_debut }}</span>
        </div>
        <div class="row">
            <span class="label">Date de fin :</span>
            <span class="value">{{ $reservation->date_fin }}</span>
        </div>
        <div class="row">
            <span class="label">Heure de début :</span>
            <span class="value">{{ $reservation->heure_debut }}</span>
        </div>
        <div class="row">
            <span class="label">Heure de fin :</span>
            <span class="value">{{ $reservation->heure_fin }}</span>
        </div>
        @if($reservation->transaction_id)
        <div class="row">
            <span class="label">Transaction :</span>
            <span class="value">{{ $reservation->transaction_id }}</span>
        </div>
        @endif
    </div>

    <div class="total">
        <div class="row">
            <span class="label" style="font-size:18px;">Montant total :</span>
            <span class="value">{{ number_format($reservation->montant_total, 0, ',', ' ') }} FCFA</span>
        </div>
    </div>

    <div class="footer">
        <p>Ce document fait office de justificatif de réservation.</p>
        <p>© {{ date('Y') }} Élite Offices - Tous droits réservés</p>
    </div>
</body>
</html>