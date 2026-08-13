<template>
    <Head title="Paiement" />
    <MainLayout>
        <div class="max-w-md mx-auto px-4 py-12">
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold text-center mb-6">💳 Paiement de l'acompte</h2>

                <!-- Résumé réservation -->
                <div class="rounded-lg p-4 mb-6" style="background-color: #f8fafc;">
                    <h3 class="font-bold mb-3">Résumé de la réservation</h3>
                    <p class="text-sm"><span class="font-medium">Salle :</span> {{ reservation.salle?.nom }}</p>
                    <p class="text-sm"><span class="font-medium">Date :</span> {{ reservation.date_debut }} → {{ reservation.date_fin }}</p>
                    <p class="text-sm"><span class="font-medium">Heures :</span> {{ reservation.heure_debut }} - {{ reservation.heure_fin }}</p>

                    <div class="mt-3 pt-3 border-t space-y-1">
                        <div class="flex justify-between text-sm text-gray-500">
                            <span>Montant total :</span>
                            <span>{{ Number(reservation.montant_total).toLocaleString() }} FCFA</span>
                        </div>
                        <div class="flex justify-between font-bold text-lg">
                            <span>Acompte à payer (50%) :</span>
                            <span style="color: #E8A93B;">{{ Number(reservation.acompte).toLocaleString() }} FCFA</span>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">
                            * Le solde de {{ Number(reservation.montant_total - reservation.acompte).toLocaleString() }} FCFA sera réglé sur place.
                        </p>
                    </div>
                </div>

                <!-- Formulaire paiement -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Opérateur</label>
                        <select v-model="form.operateur"
                            class="mt-1 w-full border rounded-md p-2">
                            <option value="mtn">MTN Mobile Money</option>
                            <option value="orange">Orange Money</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Numéro de téléphone</label>
                        <input v-model="form.telephone" type="tel" placeholder="6XXXXXXXX"
                            class="mt-1 w-full border rounded-md p-2">
                        <p class="text-xs text-gray-500 mt-1">
                            Vous recevrez une demande de paiement sur ce numéro
                        </p>
                    </div>

                    <div v-if="erreur" class="p-3 bg-red-100 text-red-700 rounded text-sm">
                        {{ erreur }}
                    </div>

                    <button @click="payer"
                        :disabled="!form.telephone || chargement"
                        class="w-full py-3 rounded-md font-bold transition disabled:opacity-50"
                        style="background-color: #0F1B3C; color: white;">
                        {{ chargement ? 'Traitement...' : 'Payer l\'acompte de ' + Number(reservation.acompte).toLocaleString() + ' FCFA' }}
                    </button>

                    <p class="text-xs text-gray-500 text-center">
                        🔒 Paiement sécurisé via Mobile Money
                    </p>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { Head, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref } from 'vue';

const props = defineProps({
    reservation: Object,
    errors: Object
});

const form = ref({
    reservation_id: props.reservation.id,
    operateur: 'mtn',
    telephone: ''
});

const chargement = ref(false);
const erreur = ref('');

const payer = () => {
    chargement.value = true;
    erreur.value = '';
    router.post('/paiement/process', form.value, {
        onError: (errors) => {
            erreur.value = errors.message || 'Une erreur est survenue.';
            chargement.value = false;
        },
        onFinish: () => {
            chargement.value = false;
        }
    });
};
</script>