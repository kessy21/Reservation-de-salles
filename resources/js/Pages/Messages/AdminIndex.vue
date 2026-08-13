<template>
    <Head title="Messages des clients" />
    <MainLayout>
        <div class="max-w-4xl mx-auto px-4 py-8">
            <h1 class="text-2xl font-bold mb-6 flex items-center gap-2">
                💬 Messages des clients
                <span v-if="nonLus > 0"
                    class="text-xs font-bold px-2 py-1 rounded-full bg-red-500 text-white">
                    {{ nonLus }} non lu(s)
                </span>
            </h1>

            <div v-if="salles.length === 0"
                class="bg-white p-8 rounded-lg shadow text-center text-gray-500">
                Aucun message de client pour le moment.
            </div>

            <div v-else class="space-y-6">
                <div v-for="salle in sallesAvecMessages" :key="salle.id"
                    class="bg-white rounded-lg shadow overflow-hidden">

                    <!-- En-tête salle -->
                    <div class="p-4 flex items-center justify-between"
                        style="background-color: #0F1B3C;">
                        <h2 class="font-bold flex items-center gap-2" style="color: white;">
                            🏢 {{ salle.nom }}
                            <span v-if="messagesNonLus(salle) > 0"
                                class="text-xs px-2 py-0.5 rounded-full bg-red-500 text-white">
                                {{ messagesNonLus(salle) }} non lu(s)
                            </span>
                        </h2>
                        <Link :href="'/salles/' + salle.id"
                            class="text-xs px-3 py-1 rounded"
                            style="background-color: #E8A93B; color: #0F1B3C;">
                            Voir la salle
                        </Link>
                    </div>

                    <!-- Messages -->
                    <div class="h-64 overflow-y-auto p-4 space-y-3 bg-gray-50"
                        :ref="el => { if (el) chatRefs[salle.id] = el }">
                        <div v-if="!salle.messages || salle.messages.length === 0"
                            class="text-center text-gray-400 py-8">
                            Aucun message pour cette salle.
                        </div>
                        <div v-for="msg in salle.messages" :key="msg.id"
                            class="p-3 rounded-lg max-w-[80%]"
                            :style="msg.expediteur === 'administrateur'
                                ? 'background-color: #0F1B3C; color: white; margin-left: auto;'
                                : 'background-color: #f3f4f6; color: #111827;'">
                            <p class="text-xs font-bold mb-1 opacity-70">
                                {{ msg.expediteur === 'administrateur'
                                    ? '👨‍💼 Vous'
                                    : '👤 ' + msg.user?.prenom + ' ' + msg.user?.nom }}
                            </p>
                            <p class="text-sm">{{ msg.contenu }}</p>
                            <p class="text-xs opacity-50 mt-1">
                                {{ new Date(msg.created_at).toLocaleString('fr-FR') }}
                            </p>
                        </div>
                    </div>

                    <!-- Formulaire réponse admin -->
                    <div class="p-4 border-t flex gap-2">
                        <input v-model="reponses[salle.id]"
                            type="text"
                            placeholder="Votre réponse..."
                            @keyup.enter="repondre(salle)"
                            class="flex-1 border rounded-md p-2 text-sm">
                        <button @click="repondre(salle)"
                            :disabled="!reponses[salle.id]?.trim()"
                            class="px-4 py-2 rounded font-semibold text-sm transition disabled:opacity-50"
                            style="background-color: #0F1B3C; color: white;">
                            Répondre
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { Link, Head, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref, computed, onMounted, nextTick } from 'vue';

const props = defineProps({
    salles: Array,
    nonLus: Number
});

const reponses = ref({});
const chatRefs = ref({});

// Afficher seulement les salles qui ont des messages
const sallesAvecMessages = computed(() => {
    return props.salles.filter(s => s.messages && s.messages.length > 0);
});

const messagesNonLus = (salle) => {
    return salle.messages?.filter(m => !m.est_lu && m.expediteur === 'client').length || 0;
};

onMounted(() => {
    nextTick(() => {
        sallesAvecMessages.value.forEach(salle => {
            if (chatRefs.value[salle.id]) {
                chatRefs.value[salle.id].scrollTop = chatRefs.value[salle.id].scrollHeight;
            }
        });
    });
});

const repondre = (salle) => {
    if (!reponses.value[salle.id]?.trim()) return;

    // Trouver le user_id du dernier client qui a écrit
    const clientMessage = salle.messages?.find(m => m.expediteur === 'client');
    if (!clientMessage) return;

    router.post(`/messages/salle/${salle.id}/repondre`, {
        contenu: reponses.value[salle.id],
        user_id: clientMessage.user_id
    }, {
        preserveScroll: true,
        onSuccess: () => {
            reponses.value[salle.id] = '';
            nextTick(() => {
                if (chatRefs.value[salle.id]) {
                    chatRefs.value[salle.id].scrollTop = chatRefs.value[salle.id].scrollHeight;
                }
            });
        }
    });
};
</script>