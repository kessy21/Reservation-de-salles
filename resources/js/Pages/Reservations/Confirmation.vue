<template>
    <Head title="Réservation confirmée" />
    <MainLayout>
        <div class="max-w-lg mx-auto px-4 py-12">
            <div class="bg-white p-8 rounded-lg shadow-lg text-center">
                <div class="text-6xl mb-4">✅</div>
                <h2 class="text-2xl font-bold text-green-600 mb-2">Réservation confirmée !</h2>
                <p class="text-gray-600 mb-6">Votre acompte a été enregistré avec succès.</p>

                <!-- Détails -->
                <div class="bg-gray-50 p-4 rounded-lg text-left mb-6">
                    <h3 class="font-bold mb-3">Détails de la réservation</h3>
                    <div class="space-y-2 text-sm">
                        <p><span class="font-medium">N° :</span> #{{ reservation.id }}</p>
                        <p><span class="font-medium">Salle :</span> {{ reservation.salle?.nom }}</p>
                        <p><span class="font-medium">Quartier :</span> {{ reservation.salle?.quartier }}</p>
                        <p><span class="font-medium">Date début :</span> {{ reservation.date_debut }}</p>
                        <p><span class="font-medium">Date fin :</span> {{ reservation.date_fin }}</p>
                        <p><span class="font-medium">Heures :</span> {{ reservation.heure_debut }} - {{ reservation.heure_fin }}</p>

                        <div class="pt-3 mt-3 border-t space-y-1">
                            <div class="flex justify-between">
                                <span class="font-medium">Montant total :</span>
                                <span>{{ Number(reservation.montant_total).toLocaleString() }} FCFA</span>
                            </div>
                            <div class="flex justify-between text-green-600 font-bold">
                                <span>Acompte payé (50%) :</span>
                                <span>{{ Number(reservation.acompte).toLocaleString() }} FCFA</span>
                            </div>
                            <div class="flex justify-between" style="color: #E8A93B;">
                                <span class="font-medium">Solde restant :</span>
                                <span class="font-bold">{{ Number(reservation.montant_total - reservation.acompte).toLocaleString() }} FCFA</span>
                            </div>
                            <p class="text-xs text-gray-400">* Le solde sera réglé sur place le jour de la réservation.</p>
                        </div>

                        <div class="pt-2">
                            <span class="px-2 py-1 rounded text-xs font-bold"
                                :class="{
                                    'bg-yellow-100 text-yellow-800': reservation.statut === 'en_attente',
                                    'bg-green-100 text-green-800': reservation.statut === 'payee',
                                }">
                                {{ reservation.statut === 'payee' ? '✅ Confirmée' : '⏳ En attente' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Note annulation -->
                <div class="bg-blue-50 border-l-4 border-blue-400 p-3 rounded text-left mb-6 text-sm text-blue-700">
                    ℹ️ Vous pouvez annuler cette réservation <strong>dans les 7 jours</strong> suivant la réservation. Passé ce délai, l'annulation ne sera plus possible.
                </div>

                <!-- Actions -->
                <div class="flex gap-4 justify-center flex-wrap">
                    <a :href="'/recu/' + reservation.id + '/telecharger'"
                        class="px-6 py-2 rounded font-semibold transition"
                        style="background-color: #6d28d9; color: white;">
                        📄 Télécharger le reçu PDF
                    </a>
                    <Link href="/dashboard"
                        class="px-6 py-2 rounded font-semibold transition"
                        style="background-color: #0F1B3C; color: white;">
                        Mon tableau de bord
                    </Link>
                    <Link href="/salles"
                        class="px-6 py-2 rounded font-semibold transition bg-gray-200 text-gray-700">
                        Voir les salles
                    </Link>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { Link, Head } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';

defineProps({
    reservation: Object
});
</script>