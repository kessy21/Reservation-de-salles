<template>
    <Head title="Ajouter une salle" />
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

        <div class="max-w-3xl mx-auto px-4 py-10">
            <h1 class="text-2xl font-bold mb-6 flex items-center gap-2">+ Ajouter une salle</h1>

            <div class="bg-white rounded-lg shadow p-8">
                <form @submit.prevent="submit">
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Nom de la salle</label>
                            <input v-model="form.nom" type="text" required
                                class="w-full border rounded-md p-3">
                            <div v-if="form.errors.nom" class="text-red-500 text-sm mt-1">{{ form.errors.nom }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Quartier</label>
                            <input v-model="form.quartier" type="text" required
                                class="w-full border rounded-md p-3">
                            <div v-if="form.errors.quartier" class="text-red-500 text-sm mt-1">{{ form.errors.quartier }}</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Capacité (personnes)</label>
                            <input v-model="form.capacite" type="number" required min="1"
                                class="w-full border rounded-md p-3">
                            <div v-if="form.errors.capacite" class="text-red-500 text-sm mt-1">{{ form.errors.capacite }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Prix par heure (FCFA)</label>
                            <input v-model="form.prix_par_heure" type="number" required min="0"
                                class="w-full border rounded-md p-3">
                            <div v-if="form.errors.prix_par_heure" class="text-red-500 text-sm mt-1">{{ form.errors.prix_par_heure }}</div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Description</label>
                        <textarea v-model="form.description" rows="3"
                            class="w-full border rounded-md p-3"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">
                            Équipements (séparés par des virgules)
                        </label>
                        <input v-model="form.equipements" type="text"
                            placeholder="Wi-Fi, Climatisation, Vidéoprojecteur..."
                            class="w-full border rounded-md p-3">
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Image de la salle</label>
                        <input @input="form.image_principale = $event.target.files[0]" type="file" accept="image/*"
                            class="w-full border rounded-md p-3">
                        <div v-if="form.errors.image_principale" class="text-red-500 text-sm mt-1">
                            {{ form.errors.image_principale }}
                        </div>
                    </div>

                    <button type="submit" :disabled="form.processing"
                        class="w-full py-3 rounded-md font-semibold transition disabled:opacity-50"
                        style="background-color: #0F1B3C; color: white;">
                        + Créer la salle
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link, useForm, Head } from '@inertiajs/vue3';

const form = useForm({
    nom: '',
    quartier: '',
    capacite: '',
    prix_par_heure: '',
    description: '',
    equipements: '',
    image_principale: null,
});

const submit = () => {
    form.post('/admin/salles', {
        forceFormData: true,
    });
};
</script>