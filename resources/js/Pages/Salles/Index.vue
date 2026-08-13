<template>
    <Head title="Nos Salles" />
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
                        <template v-if="$page.props.auth.user">
                            <Link href="/dashboard" style="color: #ffffff;" class="hover:opacity-80 transition flex items-center gap-1">
                                📋 Mes réservations
                            </Link>
                            <Link href="/messages" style="color: #ffffff;" class="hover:opacity-80 transition flex items-center gap-1">
                                ✉️ Messages
                            </Link>
                            <div class="flex items-center gap-2">
                                <span class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm"
                                    style="background-color: #E8A93B; color: #0F1B3C;">
                                    {{ $page.props.auth.user.prenom?.charAt(0) }}
                                </span>
                                <Link href="/logout" method="post" as="button" style="color: #ffffff;" class="text-sm hover:opacity-80">
                                    ↪
                                </Link>
                            </div>
                        </template>
                        <template v-else>
                            <Link href="/login"
                                style="color: #ffffff; border: 1px solid rgba(255,255,255,0.3);"
                                class="px-4 py-1.5 rounded hover:bg-white/10 transition">
                                → Connexion
                            </Link>
                            <Link href="/register"
                                class="px-4 py-1.5 rounded font-semibold transition"
                                style="background-color: #E8A93B; color: #0F1B3C;">
                                + Inscription
                            </Link>
                        </template>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Filtres -->
        <div class="bg-white border-b py-6">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex items-center gap-2 mb-4 text-sm font-bold text-gray-500 uppercase tracking-wide">
                    ⚙️ Filtres
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">
                            Budget par jour (FCFA)
                        </p>
                        <input v-model="filtres.prix_max" type="range" min="0" max="1000000" step="10000"
                            class="w-full accent-marine">
                        <div class="flex justify-between text-xs text-gray-400 mt-1">
                            <span>0</span>
                            <span>{{ filtres.prix_max ? Number(filtres.prix_max).toLocaleString() + ' FCFA' : 'Tous' }}</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">
                            Équipements
                        </p>
                        <div class="space-y-1">
                            <label class="flex items-center gap-2 text-sm">
                                <input v-model="filtres.equipements" type="checkbox" value="Wi-Fi" class="rounded">
                                Wi-Fi Haut Débit
                            </label>
                            <label class="flex items-center gap-2 text-sm">
                                <input v-model="filtres.equipements" type="checkbox" value="Climatisation" class="rounded">
                                Climatisation
                            </label>
                            <label class="flex items-center gap-2 text-sm">
                                <input v-model="filtres.groupe_electrogene" type="checkbox" class="rounded">
                                Groupe Électrogène
                            </label>
                            <label class="flex items-center gap-2 text-sm">
                                <input v-model="filtres.equipements" type="checkbox" value="Vidéoprojecteur" class="rounded">
                                Vidéoprojecteur
                            </label>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">
                            Capacité
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <button v-for="opt in capaciteOptions" :key="opt.value"
                                @click="filtres.capacite_range = opt.value"
                                class="px-4 py-1.5 rounded-full text-sm transition"
                                :style="filtres.capacite_range === opt.value
                                    ? 'background-color: #0F1B3C; color: white;'
                                    : 'background-color: #f3f4f6; color: #374151;'">
                                {{ opt.label }}
                            </button>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between items-center mt-4">
                    <button @click="reinitialiser" class="text-sm text-gray-500 hover:underline">
                        ↺ Réinitialiser
                    </button>
                    <button @click="appliquerFiltres"
                        class="px-6 py-2 rounded font-semibold transition"
                        style="background-color: #0F1B3C; color: white;">
                        ▽ Appliquer les filtres
                    </button>
                </div>
            </div>
        </div>

        <!-- Liste des salles -->
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold">
                    {{ salles.length }} Espaces trouvés à Douala
                </h2>
            </div>

            <div v-if="salles.length === 0" class="text-center py-16 text-gray-500">
                Aucune salle ne correspond à vos critères.
            </div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <Link v-for="salle in salles" :key="salle.id" :href="'/salles/' + salle.id"
                    class="bg-white rounded-lg shadow hover:shadow-xl transition overflow-hidden group">
                    <div class="h-56 relative overflow-hidden">
                        <img :src="salle.image_principale" :alt="salle.nom"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute bottom-3 left-3 px-3 py-1 rounded-full text-sm font-bold"
                            style="background-color: #E8A93B; color: #0F1B3C;">
                            À partir de {{ Number(salle.prix_par_heure * 8).toLocaleString() }} FCFA
                        </span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-bold">{{ salle.nom }}</h3>
                        <p class="text-gray-500 text-sm mt-1">📍 {{ salle.quartier }}</p>
                        <p class="text-gray-500 text-sm">👥 Jusqu'à {{ salle.capacite }} personnes</p>
                    </div>
                </Link>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link, Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    salles: Array,
    quartiers: Array,
    filtres: Object
});

const filtres = ref({
    prix_max: props.filtres?.prix_max || '',
    capacite_range: props.filtres?.capacite_range || '',
    equipements: [],
    groupe_electrogene: false
});

const capaciteOptions = [
    { value: '', label: 'Tous' },
    { value: '1-10', label: '1-10' },
    { value: '10-50', label: '10-50' },
    { value: '50-100', label: '50-100' },
    { value: '100+', label: '100+' },
];

const appliquerFiltres = () => {
    router.get('/salles', filtres.value, { preserveState: true });
};

const reinitialiser = () => {
    filtres.value = {
        prix_max: '',
        capacite_range: '',
        equipements: [],
        groupe_electrogene: false
    };
    appliquerFiltres();
};
</script>