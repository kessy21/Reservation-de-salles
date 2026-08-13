<template>
    <Head title="Tableau de bord Admin" />
    <div class="min-h-screen bg-gray-50">
        <!-- Navigation -->
        <nav style="background-color: #0F1B3C;" class="shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <Link href="/" class="flex items-center gap-2 text-xl font-bold" style="color: #ffffff;">
                        <span class="w-8 h-8 rounded flex items-center justify-center text-sm"
                            style="background-color: #E8A93B; color: #0F1B3C;">🏢</span>
                        <span style="color: #ffffff;">Élite Offices</span>
                    </Link>
                    <div class="flex items-center space-x-4">
                        <Link href="/salles" style="color: #ffffff;" class="hover:opacity-80 transition flex items-center gap-1">
                            🔍 Salles
                        </Link>
                        <Link href="/messages" style="color: #ffffff;" class="hover:opacity-80 transition flex items-center gap-1 relative">
                            ✉️ Messages
                            <span v-if="$page.props.messagesNonLus > 0"
                                class="absolute -top-2 -right-3 text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center"
                                style="background-color: red; color: white;">
                                {{ $page.props.messagesNonLus }}
                            </span>
                        </Link>
                        <Link href="/dashboard" style="color: #ffffff;" class="hover:opacity-80 transition flex items-center gap-1">
                            ⚙️ Administration
                        </Link>
                        <div class="flex items-center gap-2 border-l pl-4" style="border-color: rgba(255,255,255,0.2);">
                            <span class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm"
                                style="background-color: #E8A93B; color: #0F1B3C;">
                                {{ $page.props.auth.user.prenom?.charAt(0) }}
                            </span>
                            <div class="text-xs">
                                <p style="color: #ffffff;" class="font-semibold leading-tight">
                                    {{ $page.props.auth.user.prenom }} {{ $page.props.auth.user.nom }}
                                </p>
                                <p style="color: #E8A93B;" class="leading-tight">ADMINISTRATEUR</p>
                            </div>
                            <Link href="/logout" method="post" as="button" style="color: #ffffff;" class="ml-2">
                                ↪
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Actions rapides -->
        <div class="bg-gray-100 py-6">
            <div class="max-w-7xl mx-auto px-4">
                <p class="font-bold mb-4 flex items-center gap-2">⚡ Actions rapides</p>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <Link href="/admin/salles/create" class="rounded-lg p-5 cursor-pointer hover:opacity-90 transition block"
                        style="background-color: #0F1B3C; color: white;">
                        <p class="font-bold flex items-center gap-1">+ Ajouter une salle ›</p>
                        <p class="text-xs opacity-70 mt-1">Créer un nouvel espace</p>
                    </Link>
                    <Link href="/admin/salles/gerer" class="bg-white rounded-lg p-5 shadow hover:shadow-md transition">
                        <p class="font-bold flex items-center gap-1">✎ Gérer les salles ›</p>
                        <p class="text-xs text-gray-500 mt-1">Modifier, activer, désactiver</p>
                    </Link>
                    <Link href="/admin/reservations" class="bg-white rounded-lg p-5 shadow hover:shadow-md transition">
                        <p class="font-bold flex items-center gap-1">📅 Toutes les réservations ›</p>
                        <p class="text-xs text-gray-500 mt-1">Historique complet</p>
                    </Link>
                    <Link href="/messages" class="bg-white rounded-lg p-5 shadow hover:shadow-md transition">
                        <p class="font-bold flex items-center gap-1">✉️ Messages ›</p>
                        <p class="text-xs text-gray-500 mt-1">Demandes et négociations</p>
                    </Link>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold flex items-center gap-2">⊞ Tableau de bord</h1>
                    <p class="text-sm text-gray-400 mt-1">Accueil › Administration</p>
                </div>
                <p class="text-sm text-gray-400">🕐 {{ dateActuelle }}</p>
            </div>

            <!-- Cartes stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                <div class="bg-white rounded-lg shadow p-5 border-l-4" style="border-color: #0F1B3C;">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded flex items-center justify-center text-lg"
                            style="background-color: #eef0f5;">🏢</span>
                        <div>
                            <p class="text-2xl font-bold">{{ stats.total_salles }}</p>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Salles actives</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-5 border-l-4" style="border-color: #E8A93B;">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded flex items-center justify-center text-lg"
                            style="background-color: #fdf3e0;">📅</span>
                        <div>
                            <p class="text-2xl font-bold">{{ stats.total_reservations }}</p>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Réservations totales</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-5 border-l-4 border-green-500">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded flex items-center justify-center text-lg bg-green-50">🗓️</span>
                        <div>
                            <p class="text-2xl font-bold">{{ stats.reservations_ce_mois }}</p>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Ce mois-ci</p>
                            <span class="text-xs text-green-600 bg-green-50 px-2 py-0.5 rounded-full">↗ Mois en cours</span>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-5 border-l-4 border-red-500">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded flex items-center justify-center text-lg bg-red-50">💰</span>
                        <div>
                            <p class="text-2xl font-bold">{{ Number(stats.chiffre_affaires).toLocaleString() }}</p>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Chiffre d'affaires (FCFA)</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alerte payer sur place -->
            <div v-if="stats.payer_sur_place > 0"
                class="rounded-lg p-4 mb-4 flex items-center justify-between"
                style="background-color: #fef3c7; border-left: 4px solid #f59e0b;">
                <span>🏢 {{ stats.payer_sur_place }} réservation(s) en attente de paiement sur place</span>
                <Link href="/admin/reservations" class="text-sm font-semibold hover:underline" style="color: #0F1B3C;">
                    Voir →
                </Link>
            </div>

            <!-- Alerte messages -->
            <div v-if="stats.messages_non_lus > 0"
                class="rounded-lg p-4 mb-6 flex items-center justify-between"
                style="background-color: #fdf3e0; border-left: 4px solid #E8A93B;">
                <span>📩 {{ stats.messages_non_lus }} message(s) non lu(s) de clients</span>
                <Link href="/messages" class="text-sm font-semibold hover:underline" style="color: #0F1B3C;">
                    Voir les messages →
                </Link>
            </div>

            <!-- Tableau réservations -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="flex justify-between items-center p-6 border-b">
                    <h2 class="font-bold flex items-center gap-2">🕐 Dernières réservations</h2>
                    <span class="text-xs bg-gray-100 px-3 py-1 rounded-full">{{ reservations.length }} entrées</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead style="background-color: #0F1B3C;">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Réf.</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Client</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Salle</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Montant</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Statut</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-if="reservations.length === 0">
                                <td colspan="7" class="px-6 py-8 text-center text-gray-400">
                                    Aucune réservation pour le moment.
                                </td>
                            </tr>
                            <tr v-for="res in reservations" :key="res.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-mono text-sm">#{{ String(res.id).padStart(4, '0') }}</td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-sm">{{ res.user?.prenom }} {{ res.user?.nom }}</p>
                                    <p class="text-xs text-gray-400">{{ res.user?.email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded text-xs font-semibold"
                                        style="background-color: #fdf3e0; color: #92400e;">
                                        {{ res.salle?.nom }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <p>{{ res.date_debut }}</p>
                                    <p class="text-xs text-gray-400">{{ res.heure_debut }} - {{ res.heure_fin }}</p>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <p class="font-semibold">{{ Number(res.montant_total).toLocaleString() }} FCFA</p>
                                    <p v-if="res.acompte > 0" class="text-xs text-green-600">
                                        Acompte : {{ Number(res.acompte).toLocaleString() }} FCFA
                                    </p>
                                    <p v-if="res.acompte > 0" class="text-xs" style="color: #E8A93B;">
                                        Solde : {{ Number(res.montant_total - res.acompte).toLocaleString() }} FCFA
                                    </p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded text-xs font-bold"
                                        :class="{
                                            'bg-yellow-100 text-yellow-800': res.statut === 'en_attente',
                                            'bg-blue-100 text-blue-800': res.statut === 'payer_sur_place',
                                            'bg-green-100 text-green-800': res.statut === 'payee' || res.statut === 'confirmee',
                                            'bg-red-100 text-red-800': res.statut === 'annulee'
                                        }">
                                        ●
                                        {{ res.statut === 'payee' ? 'CONFIRMÉE'
                                         : res.statut === 'confirmee' ? 'CONFIRMÉE'
                                         : res.statut === 'en_attente' ? 'EN ATTENTE'
                                         : res.statut === 'payer_sur_place' ? 'PAYER SUR PLACE'
                                         : 'ANNULÉE' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-2">
                                        <button class="w-8 h-8 rounded bg-gray-100 hover:bg-gray-200 flex items-center justify-center">
                                            👁️
                                        </button>
                                        <!-- Bouton confirmer paiement sur place -->
                                        <button
                                            v-if="res.statut === 'payer_sur_place'"
                                            @click="confirmer(res.id)"
                                            class="px-2 py-1 rounded text-xs font-bold"
                                            style="background-color: #d1fae5; color: #065f46;">
                                            ✅ Confirmer
                                        </button>
                                        <!-- Bouton rembourser -->
                                        <button
                                            v-if="res.remboursement_statut === 'en_attente'"
                                            @click="rembourser(res.id)"
                                            class="px-2 py-1 rounded text-xs font-bold"
                                            style="background-color: #fef3c7; color: #92400e;">
                                            💰 Rembourser
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer style="background-color: #0F1B3C; color: white;" class="py-12 mt-12">
            <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <p class="font-bold text-lg flex items-center gap-2 mb-3">🏢 Élite Offices</p>
                    <p class="text-sm opacity-70 mb-4">Espaces de réunion et de conférence premium à Douala — disponibles 24h/24.</p>
                    <p class="text-sm opacity-70">📍 Rue Dubois de Saligny, Akwa, Douala</p>
                    <p class="text-sm opacity-70">📞 +237 657 10 70 74</p>
                    <p class="text-sm opacity-70">✉️ contact@eliteofficescm.com</p>
                </div>
                <div>
                    <p class="font-bold mb-3" style="color: #E8A93B;">LIENS RAPIDES</p>
                    <ul class="space-y-2 text-sm opacity-70">
                        <li>› Nos salles</li>
                        <li>› Tarifs</li>
                        <li>› Contact</li>
                        <li>› CGV</li>
                    </ul>
                </div>
                <div>
                    <p class="font-bold mb-3" style="color: #E8A93B;">HORAIRES D'OUVERTURE</p>
                    <div class="text-sm opacity-70 space-y-2">
                        <div class="flex justify-between"><span>Lun - Ven</span><span>08:00 - 22:00</span></div>
                        <div class="flex justify-between"><span>Samedi</span><span>09:00 - 20:00</span></div>
                        <div class="flex justify-between"><span>Dimanche</span><span>Sur réservation</span></div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>

<script setup>
import { Link, Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    stats: Object,
    reservations: Array
});

const dateActuelle = ref(new Date().toLocaleString('fr-FR', {
    day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit'
}));

const confirmer = (id) => {
    if (confirm('Confirmer le paiement sur place de cette réservation ?')) {
        router.post(`/reservations/${id}/confirmer`);
    }
};

const rembourser = (id) => {
    if (confirm('Confirmer le remboursement de cette réservation ?')) {
        router.post(`/reservations/${id}/rembourser`);
    }
};
</script>