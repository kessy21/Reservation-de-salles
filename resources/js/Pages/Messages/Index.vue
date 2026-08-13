<template>
    <Head title="Mes Messages" />
    <MainLayout>
        <div class="max-w-4xl mx-auto px-4 py-8">
            <h1 class="text-2xl font-bold mb-6 flex items-center gap-2">
                💬 Mes Messages
                <span v-if="nonLus > 0"
                    class="text-xs font-bold px-2 py-1 rounded-full bg-red-500 text-white">
                    {{ nonLus }} nouveau(x)
                </span>
            </h1>

            <div v-if="salles.length === 0"
                class="bg-white p-8 rounded-lg shadow text-center text-gray-500">
                Vous n'avez pas encore de conversations.
                <br>
                <Link href="/salles" class="hover:underline mt-2 inline-block" style="color: #0F1B3C;">
                    Visiter nos salles pour poser une question
                </Link>
            </div>

            <div v-else class="space-y-6">
                <div v-for="salle in salles" :key="salle.id"
                    class="bg-white rounded-lg shadow overflow-hidden">

                    <!-- En-tête salle -->
                    <div class="p-4 flex items-center justify-between"
                        style="background-color: #0F1B3C;">
                        <h2 class="font-bold flex items-center gap-2" style="color: white;">
                            🏢 {{ salle.nom }}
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
                                {{ msg.expediteur === 'administrateur' ? '👨‍💼 Admin' : '👤 Moi' }}
                            </p>
                            <p class="text-sm">{{ msg.contenu }}</p>
                            <p class="text-xs opacity-50 mt-1">
                                {{ new Date(msg.created_at).toLocaleString('fr-FR') }}
                            </p>
                        </div>
                    </div>

                    <!-- Formulaire envoi -->
                    <div class="p-4 border-t flex gap-2">
                        <input v-model="nouveauxMessages[salle.id]"
                            type="text"
                            placeholder="Votre message..."
                            @keyup.enter="envoyerMessage(salle.id)"
                            class="flex-1 border rounded-md p-2 text-sm">
                        <button @click="envoyerMessage(salle.id)"
                            :disabled="!nouveauxMessages[salle.id]?.trim()"
                            class="px-4 py-2 rounded font-semibold text-sm transition disabled:opacity-50"
                            style="background-color: #0F1B3C; color: white;">
                            Envoyer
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
import { ref, onMounted, nextTick } from 'vue';

const props = defineProps({
    salles: Array,
    nonLus: Number
});

const nouveauxMessages = ref({});
const chatRefs = ref({});

// Scroller en bas de chaque conversation au chargement
onMounted(() => {
    nextTick(() => {
        props.salles.forEach(salle => {
            if (chatRefs.value[salle.id]) {
                chatRefs.value[salle.id].scrollTop = chatRefs.value[salle.id].scrollHeight;
            }
        });
    });
});

const envoyerMessage = (salleId) => {
    if (!nouveauxMessages.value[salleId]?.trim()) return;

    router.post(`/messages/salle/${salleId}`, {
        contenu: nouveauxMessages.value[salleId]
    }, {
        preserveScroll: true,
        onSuccess: () => {
            nouveauxMessages.value[salleId] = '';
            nextTick(() => {
                if (chatRefs.value[salleId]) {
                    chatRefs.value[salleId].scrollTop = chatRefs.value[salleId].scrollHeight;
                }
            });
        }
    });
};
</script>