<template>
    <Head title="Gérer les salles" />
    <MainLayout>
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold flex items-center gap-2">✎ Gérer les salles</h1>
                    <p class="text-sm text-gray-400 mt-1">Accueil › Administration › Salles</p>
                </div>
                <Link href="/admin/salles/create"
                    class="px-5 py-2 rounded font-semibold transition flex items-center gap-2"
                    style="background-color: #0F1B3C; color: white;">
                    + Ajouter une salle
                </Link>
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full">
                    <thead style="background-color: #0F1B3C;">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Photo</th>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Salle</th>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Capacité</th>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Tarifs</th>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase" style="color: #E8A93B;">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="salle in salles" :key="salle.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <img :src="salle.image_principale" :alt="salle.nom"
                                    class="w-16 h-12 object-cover rounded">
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold">{{ salle.nom }}</p>
                                <p class="text-xs text-gray-400">📍 {{ salle.quartier }}</p>
                            </td>
                            <td class="px-6 py-4 text-sm">{{ salle.capacite }} pers.</td>
                            <td class="px-6 py-4 text-sm">
                                <p>{{ Number(salle.prix_par_heure * 4).toLocaleString() }} FCFA <span class="text-xs text-gray-400">/ demi-j.</span></p>
                                <p>{{ Number(salle.prix_par_heure * 8).toLocaleString() }} FCFA <span class="text-xs text-gray-400">/ journée</span></p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-xs font-bold"
                                    :class="salle.est_disponible
                                        ? 'bg-green-100 text-green-800'
                                        : 'bg-red-100 text-red-800'">
                                    {{ salle.est_disponible ? '● Active' : '● Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <button @click="toggleDisponibilite(salle.id)"
                                        class="px-3 py-1 rounded text-xs font-semibold transition"
                                        :style="salle.est_disponible
                                            ? 'background-color: #fef3c7; color: #92400e;'
                                            : 'background-color: #d1fae5; color: #065f46;'">
                                        {{ salle.est_disponible ? 'Désactiver' : 'Activer' }}
                                    </button>
                                    <Link :href="'/salles/' + salle.id"
                                        class="px-3 py-1 rounded text-xs font-semibold"
                                        style="background-color: #e0e7ff; color: #3730a3;">
                                        Voir
                                    </Link>
                                    <button @click="supprimer(salle.id)"
                                        class="px-3 py-1 rounded text-xs font-semibold"
                                        style="background-color: #fee2e2; color: #991b1b;">
                                        Supprimer
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { Link, Head, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';

defineProps({
    salles: Array
});

const toggleDisponibilite = (id) => {
    router.post(`/admin/salles/${id}/toggle`);
};

const supprimer = (id) => {
    if (confirm('Voulez-vous vraiment supprimer cette salle ?')) {
        router.delete(`/admin/salles/${id}`);
    }
};
</script>