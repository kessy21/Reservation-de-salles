<template>
    <Head title="Élite Offices" />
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

        <!-- HERO avec carrousel -->
        <div class="relative h-[600px] overflow-hidden">
            <div v-for="(img, index) in heroImages" :key="index"
                class="absolute inset-0 transition-opacity duration-1000"
                :style="{
                    backgroundImage: `url(${img})`,
                    backgroundSize: 'cover',
                    backgroundPosition: 'center',
                    opacity: currentSlide === index ? 1 : 0
                }">
                <div class="absolute inset-0" style="background: linear-gradient(to bottom, rgba(15,27,60,0.5), rgba(15,27,60,0.7));"></div>
            </div>

            <!-- Flèches navigation -->
            <button @click="prevSlide"
                class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/80 hover:bg-white flex items-center justify-center text-xl z-10 transition">
                ‹
            </button>
            <button @click="nextSlide"
                class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/80 hover:bg-white flex items-center justify-center text-xl z-10 transition">
                ›
            </button>

            <!-- Contenu hero -->
            <div class="relative z-10 max-w-7xl mx-auto px-4 h-full flex flex-col items-center justify-center text-center">
                <span class="inline-flex items-center gap-1 px-4 py-1 rounded-full text-sm font-semibold mb-6"
                    style="background-color: #E8A93B; color: #0F1B3C;">
                    📍 Douala, Cameroun
                </span>

                <h1 class="text-5xl font-bold text-white mb-2">Trouvez l'espace</h1>
                <h1 class="text-5xl font-bold mb-6" style="color: #E8A93B;">idéal pour vos ambitions</h1>

                <p class="text-white text-lg mb-10 max-w-2xl">
                    Découvrez les meilleurs espaces de réunion, conférence et événementiels à Douala
                </p>

                <!-- Barre de recherche -->
                <div class="bg-white rounded-full shadow-2xl p-2 flex items-center gap-2 max-w-3xl w-full flex-wrap justify-center">
                    <div class="flex items-center gap-2 px-4 py-2 flex-1 min-w-[150px]">
                        <span>📍</span>
                        <select v-model="recherche.quartier" class="bg-transparent outline-none text-sm w-full">
                            <option value="">Tous les quartiers</option>
                            <option v-for="q in quartiers" :key="q" :value="q">{{ q }}</option>
                        </select>
                    </div>
                    <div class="h-6 w-px bg-gray-200"></div>
                    <div class="flex items-center gap-2 px-4 py-2 flex-1 min-w-[150px]">
                        <span>📅</span>
                        <input v-model="recherche.date" type="date" class="bg-transparent outline-none text-sm w-full">
                    </div>
                    <div class="h-6 w-px bg-gray-200"></div>
                    <div class="flex items-center gap-2 px-4 py-2 flex-1 min-w-[150px]">
                        <span>👥</span>
                        <select v-model="recherche.capacite" class="bg-transparent outline-none text-sm w-full">
                            <option value="">Capacité</option>
                            <option value="10">1-10 personnes</option>
                            <option value="50">10-50 personnes</option>
                            <option value="100">50-100 personnes</option>
                            <option value="999">100+ personnes</option>
                        </select>
                    </div>
                    <button @click="rechercher"
                        class="px-6 py-3 rounded-full font-semibold flex items-center gap-2 transition"
                        style="background-color: #E8A93B; color: #0F1B3C;">
                        🔍 Rechercher
                    </button>
                </div>

                <!-- Stats -->
                <div class="flex gap-12 mt-12">
                    <div class="text-center">
                        <p class="text-4xl font-bold" style="color: #E8A93B;">{{ stats.total_salles }}</p>
                        <p class="text-white text-sm">ESPACES DISPONIBLES</p>
                    </div>
                    <div class="text-center">
                        <p class="text-4xl font-bold" style="color: #E8A93B;">24/7</p>
                        <p class="text-white text-sm">DISPONIBILITÉ</p>
                    </div>
                    <div class="text-center">
                        <p class="text-4xl font-bold" style="color: #E8A93B;">100%</p>
                        <p class="text-white text-sm">SATISFACTION</p>
                    </div>
                </div>

                <!-- Indicateurs carrousel -->
                <div class="flex gap-2 mt-8">
                    <button v-for="(img, index) in heroImages" :key="index"
                        @click="currentSlide = index"
                        class="w-2.5 h-2.5 rounded-full transition"
                        :style="{ backgroundColor: currentSlide === index ? '#E8A93B' : 'rgba(255,255,255,0.5)' }">
                    </button>
                </div>
            </div>
        </div>

        <!-- Section avantages -->
        <div class="max-w-7xl mx-auto px-4 py-16">
            <h2 class="text-3xl font-bold text-center mb-12">Pourquoi choisir Élite Offices ?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6 bg-white rounded-lg shadow">
                    <div class="text-4xl mb-4">📅</div>
                    <h3 class="text-xl font-bold mb-2">Réservation facile</h3>
                    <p class="text-gray-600">Réservez votre salle en ligne en quelques minutes</p>
                </div>
                <div class="text-center p-6 bg-white rounded-lg shadow">
                    <div class="text-4xl mb-4">💳</div>
                    <h3 class="text-xl font-bold mb-2">Paiement Mobile Money</h3>
                    <p class="text-gray-600">Payez facilement via MTN MoMo ou Orange Money</p>
                </div>
                <div class="text-center p-6 bg-white rounded-lg shadow">
                    <div class="text-4xl mb-4">💬</div>
                    <h3 class="text-xl font-bold mb-2">Support en ligne</h3>
                    <p class="text-gray-600">Discutez directement avec notre équipe</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link, Head, router } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    quartiers: {
        type: Array,
        default: () => []
    },
    stats: {
        type: Object,
        default: () => ({ total_salles: 0 })
    }
});

const heroImages = [
    '/images/hero/hero1.jpeg',
    '/images/hero/hero2.jpeg',
    '/images/hero/hero3.jpeg',
];

const currentSlide = ref(0);
let interval = null;

const nextSlide = () => {
    currentSlide.value = (currentSlide.value + 1) % heroImages.length;
};

const prevSlide = () => {
    currentSlide.value = (currentSlide.value - 1 + heroImages.length) % heroImages.length;
};

onMounted(() => {
    interval = setInterval(nextSlide, 5000);
});

onUnmounted(() => {
    if (interval) clearInterval(interval);
});

const recherche = ref({
    quartier: '',
    date: '',
    capacite: ''
});

const rechercher = () => {
    router.get('/salles', recherche.value);
};
</script>