<template>
    <Head title="Mon Espace Client" />
    <MainLayout>
        <div class="max-w-7xl mx-auto px-4 py-8">
            <h1 class="text-2xl font-bold mb-6">Mon Espace Client</h1>

            <!-- Message de succès -->
            <div v-if="$page.props.flash?.success"
                class="mb-6 p-4 rounded-lg bg-green-100 text-green-700 flex items-center gap-2">
                ✅ {{ $page.props.flash.success }}
            </div>

            <!-- Message d'erreur -->
            <div v-if="$page.props.errors?.message"
                class="mb-6 p-4 rounded-lg bg-red-100 text-red-700 flex items-center gap-2">
                ❌ {{ $page.props.errors.message }}
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <h2 class="text-xl font-bold p-6 border-b">Mes Réservations</h2>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead style="background-color: #0F1B3C;">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Salle</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Date début</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Date fin</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Montant total</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Acompte payé</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Solde restant</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Statut</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-if="reservations.length === 0">
                                <td colspan="8" class="px-6 py-8 text-center text-gray-400">
                                    Vous n'avez pas encore de réservations.
                                    <Link href="/salles" class="hover:underline ml-1" style="color: #0F1B3C;">
                                        Réserver une salle
                                    </Link>
                                </td>
                            </tr>
                            <tr v-for="res in reservations" :key="res.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-sm">{{ res.salle?.nom }}</td>
                                <td class="px-6 py-4 text-sm">{{ res.date_debut }}</td>
                                <td class="px-6 py-4 text-sm">{{ res.date_fin }}</td>
                                <td class="px-6 py-4 text-sm font-semibold">
                                    {{ Number(res.montant_total).toLocaleString() }} FCFA
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span v-if="res.statut === 'payee' || res.statut === 'confirmee'" class="text-green-600 font-semibold">
                                        {{ Number(res.acompte).toLocaleString() }} FCFA
                                    </span>
                                    <span v-else class="text-gray-400">—</span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span v-if="res.statut === 'payee' || res.statut === 'confirmee'" style="color: #E8A93B;" class="font-semibold">
                                        {{ Number(res.montant_total - res.acompte).toLocaleString() }} FCFA
                                    </span>
                                    <span v-else class="text-gray-400">—</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-1">
                                        <span class="px-2 py-1 rounded text-xs font-bold w-fit"
                                            :class="{
                                                'bg-yellow-100 text-yellow-800': res.statut === 'en_attente',
                                                'bg-blue-100 text-blue-800': res.statut === 'payer_sur_place',
                                                'bg-green-100 text-green-800': res.statut === 'payee' || res.statut === 'confirmee',
                                                'bg-red-100 text-red-800': res.statut === 'annulee'
                                            }">
                                            {{ res.statut === 'payee' ? '✅ Confirmée'
                                             : res.statut === 'confirmee' ? '✅ Confirmée'
                                             : res.statut === 'payer_sur_place' ? '🏢 Payer sur place'
                                             : res.statut === 'en_attente' ? '⏳ En attente'
                                             : '❌ Annulée' }}
                                        </span>
                                        <!-- Remboursement -->
                                        <span v-if="res.remboursement_statut === 'en_attente'"
                                            class="px-2 py-1 rounded text-xs font-bold bg-orange-100 text-orange-700 w-fit">
                                            💰 Remboursement en cours
                                        </span>
                                        <span v-if="res.remboursement_statut === 'effectue'"
                                            class="px-2 py-1 rounded text-xs font-bold bg-green-100 text-green-700 w-fit">
                                            💰 Remboursé
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-2">
                                        <!-- Bouton Payer l'acompte -->
                                        <Link v-if="res.statut === 'en_attente'"
                                            :href="'/paiement/' + res.id"
                                            class="px-3 py-1 rounded text-xs font-semibold text-center"
                                            style="background-color: #0F1B3C; color: white;">
                                            Payer l'acompte
                                        </Link>

                                        <!-- Bouton Annuler — seulement si dans les 7 jours ET pas encore confirmée -->
                                        <button
                                            v-if="peutAnnuler(res.created_at, res.statut)"
                                            @click="annuler(res.id, res.statut === 'payee')"
                                            class="px-3 py-1 rounded text-xs font-semibold"
                                            style="background-color: #fee2e2; color: #991b1b;">
                                            Annuler
                                        </button>

                                        <!-- Message si annulation impossible -->
                                        <span
                                            v-if="res.statut !== 'annulee' && !peutAnnuler(res.created_at, res.statut)"
                                            class="text-xs text-gray-400 italic">
                                            {{ res.statut === 'confirmee' ? 'Réservation confirmée' : 'Annulation expirée' }}
                                        </span>

                                        <!-- Télécharger reçu -->
                                        <a v-if="res.statut === 'payee' || res.statut === 'confirmee'"
                                            :href="'/recu/' + res.id + '/telecharger'"
                                            class="px-3 py-1 rounded text-xs font-semibold text-center"
                                            style="background-color: #ede9fe; color: #6d28d9;">
                                            📄 Reçu PDF
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { Link, Head, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';

defineProps({
    reservations: Array
});

const peutAnnuler = (createdAt, statut) => {
    // Impossible d'annuler si confirmée ou déjà annulée
    if (statut === 'confirmee' || statut === 'annulee') return false;

    // Vérifier le délai de 7 jours
    const dateCreation = new Date(createdAt);
    const maintenant = new Date();
    const diffJours = (maintenant - dateCreation) / (1000 * 60 * 60 * 24);
    return diffJours <= 7;
};

const annuler = (id, estPayee) => {
    const message = estPayee
        ? 'Voulez-vous vraiment annuler cette réservation ?\nVotre acompte vous sera remboursé sous 48h.'
        : 'Voulez-vous vraiment annuler cette réservation ?';

    if (confirm(message)) {
        router.post(`/reservations/${id}/annuler`);
    }
};
</script>