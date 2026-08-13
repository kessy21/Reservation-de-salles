<template>
    <MainLayout>
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                <!-- Colonne gauche : Infos salle -->
                <div>
                    <div class="h-64 rounded-lg overflow-hidden">
                        <img :src="salle.image_principale" :alt="salle.nom" class="w-full h-full object-cover">
                    </div>

                    <!-- Visite virtuelle 360° -->
                    <div class="mt-4 bg-white p-4 rounded-lg shadow">
                        <h3 class="font-bold mb-3">🎥 Visite virtuelle 360°</h3>
                        <div v-if="salle.images_360 && salle.images_360.length > 0">
                            <div v-if="!afficherVisite">
                                <button @click="lancerVisite"
                                    class="w-full py-3 rounded-lg font-semibold flex items-center justify-center gap-2 transition"
                                    style="background-color: #0F1B3C; color: white;">
                                    🎥 Lancer la visite virtuelle 360°
                                </button>
                            </div>
                            <div v-else>
                                <div id="panorama-container" style="width: 100%; height: 350px;" class="rounded-lg overflow-hidden"></div>
                                <button @click="afficherVisite = false"
                                    class="mt-2 text-sm text-gray-500 hover:underline">
                                    ✕ Fermer la visite
                                </button>
                            </div>
                        </div>
                        <div v-else class="text-center text-gray-400 py-4 text-sm">
                            Visite virtuelle non disponible pour cette salle.
                        </div>
                    </div>

                    <h1 class="text-3xl font-bold mt-4">{{ salle.nom }}</h1>
                    <p class="text-gray-600 mt-2">{{ salle.description }}</p>

                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div class="bg-white p-3 rounded shadow">
                            <p class="text-sm text-gray-500">Capacité</p>
                            <p class="font-bold">{{ salle.capacite }} personnes</p>
                        </div>
                        <div class="bg-white p-3 rounded shadow">
                            <p class="text-sm text-gray-500">Tarifs</p>
                            <p class="font-bold" style="color: #0F1B3C;">
                                {{ Number(salle.prix_par_heure * 4).toLocaleString() }} FCFA
                                <span class="text-xs font-normal text-gray-500">/ demi-journée</span>
                            </p>
                            <p class="font-bold" style="color: #E8A93B;">
                                {{ Number(salle.prix_par_heure * 8).toLocaleString() }} FCFA
                                <span class="text-xs font-normal text-gray-500">/ journée complète</span>
                            </p>
                        </div>
                        <div class="bg-white p-3 rounded shadow">
                            <p class="text-sm text-gray-500">Quartier</p>
                            <p class="font-bold">{{ salle.quartier }}</p>
                        </div>
                        <div class="bg-white p-3 rounded shadow">
                            <p class="text-sm text-gray-500">Disponibilité</p>
                            <p class="font-bold" :class="salle.est_disponible ? 'text-green-600' : 'text-red-600'">
                                {{ salle.est_disponible ? '✅ Disponible' : '❌ Indisponible' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h3 class="font-bold mb-2">Équipements :</h3>
                        <div class="flex flex-wrap gap-2">
                            <span v-for="equip in salle.equipements?.split(',').map(e => e.trim())"
                                :key="equip"
                                class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                                {{ equip }}
                            </span>
                        </div>
                    </div>

                    <!-- Disponibilités -->
                    <div class="mt-4 bg-white p-4 rounded-lg shadow">
                        <h3 class="font-bold mb-3">📅 Périodes réservées</h3>

                        <div v-if="reservations.length === 0"
                            class="text-center text-green-600 py-4 text-sm">
                            ✅ Aucune réservation pour le moment — salle entièrement disponible !
                        </div>

                        <div v-else class="space-y-2">
                            <div v-for="res in reservations" :key="res.date_debut + res.heure_debut"
                                class="flex items-center justify-between p-3 rounded-lg text-sm"
                                style="background-color: #fee2e2;">
                                <div>
                                    <p class="font-semibold text-red-700">
                                        📅 {{ res.date_debut }} → {{ res.date_fin }}
                                    </p>
                                    <p class="text-red-500 text-xs">
                                        🕐 {{ res.heure_debut }} - {{ res.heure_fin }}
                                    </p>
                                </div>
                                <span class="px-2 py-1 rounded text-xs font-bold"
                                    :class="{
                                        'bg-yellow-100 text-yellow-800': res.statut === 'en_attente' || res.statut === 'payer_sur_place',
                                        'bg-green-100 text-green-800': res.statut === 'payee' || res.statut === 'confirmee',
                                    }">
                                    {{ res.statut === 'payee' || res.statut === 'confirmee' ? '🔒 Confirmée' : '⏳ En attente' }}
                                </span>
                            </div>

                            <p class="text-xs text-gray-400 mt-2">
                                * Les périodes ci-dessus ne sont pas disponibles à la réservation.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Colonne droite : Réservation + Chat -->
                <div class="space-y-6">

                    <!-- Formulaire de réservation -->
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h2 class="text-2xl font-bold mb-4">Réserver cette salle</h2>

                        <div v-if="$page.props.auth.user">
                            <div class="space-y-4">

                                <!-- Choix de la formule -->
                                <div>
                                    <label class="block text-sm font-medium mb-2">Formule</label>
                                    <div class="grid grid-cols-2 gap-3">
                                        <button type="button"
                                            @click="choisirFormule('demi-matin')"
                                            class="p-3 rounded-lg border-2 text-sm font-semibold transition"
                                            :style="formule === 'demi-matin'
                                                ? 'border-color: #0F1B3C; background-color: #0F1B3C; color: white;'
                                                : 'border-color: #e5e7eb; color: #374151;'">
                                            🌅 Demi-journée matin<br>
                                            <span class="text-xs font-normal">08h00 – 12h00</span><br>
                                            <span class="text-xs font-bold">{{ Number(salle.prix_par_heure * 4).toLocaleString() }} FCFA</span>
                                        </button>

                                        <button type="button"
                                            @click="choisirFormule('demi-aprem')"
                                            class="p-3 rounded-lg border-2 text-sm font-semibold transition"
                                            :style="formule === 'demi-aprem'
                                                ? 'border-color: #0F1B3C; background-color: #0F1B3C; color: white;'
                                                : 'border-color: #e5e7eb; color: #374151;'">
                                            🌤️ Demi-journée après-midi<br>
                                            <span class="text-xs font-normal">13h00 – 17h00</span><br>
                                            <span class="text-xs font-bold">{{ Number(salle.prix_par_heure * 4).toLocaleString() }} FCFA</span>
                                        </button>

                                        <button type="button"
                                            @click="choisirFormule('journee')"
                                            class="p-3 rounded-lg border-2 text-sm font-semibold transition"
                                            :style="formule === 'journee'
                                                ? 'border-color: #E8A93B; background-color: #E8A93B; color: #0F1B3C;'
                                                : 'border-color: #e5e7eb; color: #374151;'">
                                            ☀️ Journée complète<br>
                                            <span class="text-xs font-normal">08h00 – 17h00</span><br>
                                            <span class="text-xs font-bold">{{ Number(salle.prix_par_heure * 8).toLocaleString() }} FCFA</span>
                                        </button>

                                        <button type="button"
                                            @click="choisirFormule('soiree')"
                                            class="p-3 rounded-lg border-2 text-sm font-semibold transition"
                                            :style="formule === 'soiree'
                                                ? 'border-color: #7c3aed; background-color: #7c3aed; color: white;'
                                                : 'border-color: #e5e7eb; color: #374151;'">
                                            🌆 Journée étendue<br>
                                            <span class="text-xs font-normal">08h00 – 20h00</span><br>
                                            <span class="text-xs font-bold">{{ Number(salle.prix_par_heure * 12).toLocaleString() }} FCFA</span>
                                        </button>

                                        <button type="button"
                                            @click="choisirFormule('nuit')"
                                            class="p-3 rounded-lg border-2 text-sm font-semibold transition"
                                            :style="formule === 'nuit'
                                                ? 'border-color: #1e40af; background-color: #1e40af; color: white;'
                                                : 'border-color: #e5e7eb; color: #374151;'">
                                            🌙 Nuit<br>
                                            <span class="text-xs font-normal">21h00 – 08h00</span><br>
                                            <span class="text-xs font-bold">{{ Number(salle.prix_par_heure * 11).toLocaleString() }} FCFA</span>
                                        </button>

                                        <button type="button"
                                            @click="choisirFormule('24h')"
                                            class="p-3 rounded-lg border-2 text-sm font-semibold transition"
                                            :style="formule === '24h'
                                                ? 'border-color: #065f46; background-color: #065f46; color: white;'
                                                : 'border-color: #e5e7eb; color: #374151;'">
                                            🕐 24 heures<br>
                                            <span class="text-xs font-normal">08h00 – 08h00</span><br>
                                            <span class="text-xs font-bold">{{ Number(salle.prix_par_heure * 24).toLocaleString() }} FCFA</span>
                                        </button>
                                    </div>
                                </div>

                                <!-- Dates -->
                                <div>
                                    <label class="block text-sm font-medium">Date de début</label>
                                    <input type="date" v-model="form.date_debut" :min="today"
                                        @change="verifierDisponibilite"
                                        class="w-full border rounded-md p-2 mt-1">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">Date de fin</label>
                                    <input type="date" v-model="form.date_fin"
                                        :min="form.date_debut || today"
                                        @change="verifierDisponibilite"
                                        class="w-full border rounded-md p-2 mt-1">
                                </div>

                                <!-- Message disponibilité -->
                                <div v-if="disponibiliteMessage"
                                    class="p-3 rounded"
                                    :class="disponible ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'">
                                    {{ disponibiliteMessage }}
                                </div>

                                <!-- Montant total -->
                                <div v-if="montant_total > 0" class="text-center p-3 rounded-lg"
                                    style="background-color: #f0f7ff;">
                                    <p class="text-2xl font-bold" style="color: #0F1B3C;">
                                        {{ Number(montant_total).toLocaleString() }} FCFA
                                    </p>
                                    <p class="text-sm text-gray-500">Montant total</p>
                                    <p class="text-sm font-semibold mt-1" style="color: #E8A93B;">
                                        Acompte (50%) : {{ Number(montant_total * 0.5).toLocaleString() }} FCFA
                                    </p>
                                </div>

                                <!-- Boutons de paiement -->
                                <div class="grid grid-cols-2 gap-3">
                                    <button @click="reserver"
                                        :disabled="!disponible || !form.date_debut || !formule"
                                        class="py-3 rounded font-bold transition text-sm"
                                        :style="disponible && form.date_debut && formule
                                            ? 'background-color: #0F1B3C; color: white;'
                                            : 'background-color: #e5e7eb; color: #9ca3af; cursor: not-allowed;'">
                                        💳 Payer l'acompte (50%)
                                    </button>

                                    <button @click="reserverSurPlace"
                                        :disabled="!disponible || !form.date_debut || !formule"
                                        class="py-3 rounded font-bold transition text-sm"
                                        :style="disponible && form.date_debut && formule
                                            ? 'background-color: #E8A93B; color: #0F1B3C;'
                                            : 'background-color: #e5e7eb; color: #9ca3af; cursor: not-allowed;'">
                                        🏢 Payer sur place
                                    </button>
                                </div>

                                <p v-if="!formule" class="text-xs text-center text-gray-400">
                                    Choisissez une formule pour continuer
                                </p>
                            </div>
                        </div>

                        <div v-else class="text-center py-6">
                            <p class="text-gray-600">
                                Veuillez vous
                                <Link href="/login" class="text-blue-600 hover:underline">connecter</Link>
                                pour réserver.
                            </p>
                        </div>
                    </div>

                    <!-- Chat -->
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-xl font-bold mb-4">💬 Poser une question</h3>

                        <div class="h-64 overflow-y-auto bg-gray-50 rounded p-4 space-y-3 mb-4"
                            ref="chatContainer">
                            <div v-if="messages.length === 0"
                                class="text-center text-gray-400 py-8">
                                Aucun message. Posez votre question !
                            </div>
                            <div v-for="msg in messages" :key="msg.id"
                                class="p-3 rounded-lg max-w-[80%]"
                                :style="msg.expediteur === 'administrateur'
                                    ? 'background-color: #0F1B3C; color: white; margin-left: auto;'
                                    : 'background-color: #f3f4f6; color: #111827;'">
                                <p class="text-xs font-bold mb-1 opacity-70">
                                    {{ msg.expediteur === 'administrateur' ? '👨‍💼 Admin' : '👤 ' + msg.user?.prenom }}
                                </p>
                                <p>{{ msg.contenu }}</p>
                            </div>
                        </div>

                        <div v-if="$page.props.auth.user" class="flex gap-2">
                            <input v-model="nouveauMessage" type="text"
                                placeholder="Votre message..."
                                @keyup.enter="envoyerMessage"
                                class="flex-1 border rounded-md p-2">
                            <button @click="envoyerMessage"
                                :disabled="!nouveauMessage.trim()"
                                class="text-white px-4 py-2 rounded disabled:opacity-50"
                                style="background-color: #0F1B3C;">
                                Envoyer
                            </button>
                        </div>
                        <div v-else class="text-center text-sm text-gray-500">
                            <Link href="/login" class="text-blue-600 hover:underline">Connectez-vous</Link>
                            pour envoyer un message.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref, nextTick } from 'vue';

const props = defineProps({
    salle: Object,
    messages: Array,
    reservations: Array
});

const today = new Date().toISOString().split('T')[0];
const formule = ref('');
const afficherVisite = ref(false);

const form = ref({
    salle_id: props.salle.id,
    date_debut: '',
    date_fin: '',
    heure_debut: '08:00',
    heure_fin: '17:00'
});

const disponible = ref(false);
const disponibiliteMessage = ref('');
const montant_total = ref(0);
const nouveauMessage = ref('');
const chatContainer = ref(null);

const lancerVisite = () => {
    afficherVisite.value = true;
    nextTick(() => {
        const script = document.getElementById('pannellum-script');
        const css = document.getElementById('pannellum-css');

        if (!css) {
            const link = document.createElement('link');
            link.id = 'pannellum-css';
            link.rel = 'stylesheet';
            link.href = 'https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css';
            document.head.appendChild(link);
        }

        const initPanorama = () => {
            if (window.pannellum && props.salle.images_360?.length > 0) {
                window.pannellum.viewer('panorama-container', {
                    type: 'equirectangular',
                    panorama: props.salle.images_360[0],
                    autoLoad: true,
                    showZoomCtrl: true,
                    showFullscreenCtrl: true,
                });
            }
        };

        if (!script) {
            const s = document.createElement('script');
            s.id = 'pannellum-script';
            s.src = 'https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js';
            s.onload = initPanorama;
            document.head.appendChild(s);
        } else {
            initPanorama();
        }
    });
};

const choisirFormule = (type) => {
    formule.value = type;
    const formules = {
        'demi-matin': { debut: '08:00', fin: '12:00', heures: 4 },
        'demi-aprem': { debut: '13:00', fin: '17:00', heures: 4 },
        'journee':    { debut: '08:00', fin: '17:00', heures: 8 },
        'soiree':     { debut: '08:00', fin: '20:00', heures: 12 },
        'nuit':       { debut: '21:00', fin: '08:00', heures: 11 },
        '24h':        { debut: '08:00', fin: '08:00', heures: 24 },
    };

    const f = formules[type];
    form.value.heure_debut = f.debut;
    form.value.heure_fin   = f.fin;
    montant_total.value    = props.salle.prix_par_heure * f.heures;
    verifierDisponibilite();
};

const reserver = () => {
    router.post('/reservations', form.value);
};

const reserverSurPlace = () => {
    router.post('/reservations/payer-sur-place', form.value);
};

const verifierDisponibilite = async () => {
    if (!form.value.date_debut || !formule.value) return;
    if (!form.value.date_fin) form.value.date_fin = form.value.date_debut;

    const params = new URLSearchParams(form.value).toString();
    const response = await fetch(`/salles/${props.salle.id}/disponibilite?${params}`);
    const data = await response.json();

    disponible.value = data.disponible;
    disponibiliteMessage.value = data.message;
};

const envoyerMessage = () => {
    if (!nouveauMessage.value.trim()) return;
    router.post(`/messages/salle/${props.salle.id}`, {
        contenu: nouveauMessage.value
    }, {
        preserveScroll: true,
        onSuccess: () => {
            nouveauMessage.value = '';
            nextTick(() => {
                if (chatContainer.value) {
                    chatContainer.value.scrollTop = chatContainer.value.scrollHeight;
                }
            });
        }
    });
};
</script>