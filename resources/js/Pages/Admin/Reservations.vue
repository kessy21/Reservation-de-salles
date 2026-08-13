<template>
    <Head title="Toutes les réservations" />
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
                        <Link href="/dashboard" style="color: #ffffff;" class="hover:opacity-80 transition">
                            ← Retour au tableau de bord
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <div class="max-w-7xl mx-auto px-4 py-8">
            <h1 class="text-2xl font-bold mb-6 flex items-center gap-2">📅 Toutes les réservations</h1>

            <div class="bg-white rounded-lg shadow overflow-hidden">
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
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-if="reservations.data.length === 0">
                                <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                                    Aucune réservation pour le moment.
                                </td>
                            </tr>
                            <tr v-for="res in reservations.data" :key="res.id" class="hover:bg-gray-50">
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
                                    <p>{{ res.date_debut }} → {{ res.date_fin }}</p>
                                    <p class="text-xs text-gray-400">{{ res.heure_debut }} - {{ res.heure_fin }}</p>
                                </td>
                                <td class="px-6 py-4 font-semibold text-sm">
                                    {{ Number(res.montant_total).toLocaleString() }} FCFA
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded text-xs font-bold"
                                        :class="{
                                            'bg-yellow-100 text-yellow-800': res.statut === 'en_attente',
                                            'bg-green-100 text-green-800': res.statut === 'payee',
                                            'bg-red-100 text-red-800': res.statut === 'annulee'
                                        }">
                                        ● {{ res.statut === 'payee' ? 'CONFIRMÉE' : res.statut === 'en_attente' ? 'EN ATTENTE' : 'ANNULÉE' }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="reservations.links.length > 3" class="flex justify-center gap-2 p-4 border-t">
                    <Link v-for="link in reservations.links" :key="link.label"
                        :href="link.url || '#'"
                        v-html="link.label"
                        class="px-3 py-1 rounded text-sm"
                        :class="link.active ? 'text-white' : 'text-gray-600 hover:bg-gray-100'"
                        :style="link.active ? 'background-color: #0F1B3C;' : ''">
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link, Head } from '@inertiajs/vue3';

defineProps({
    reservations: Object
});
</script>