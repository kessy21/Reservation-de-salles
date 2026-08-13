<template>
    <div class="min-h-screen bg-gray-50">
        <!-- Navigation -->
        <nav style="background-color: #0F1B3C;" class="shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <Link href="/" class="flex items-center gap-2 text-xl font-bold">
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
                            <Link href="/messages" style="color: #ffffff;" 
    class="hover:opacity-80 transition flex items-center gap-1 relative">
    ✉️ Messages
    <span v-if="messagesNonLus > 0"
        class="absolute -top-2 -right-3 text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center"
        style="background-color: red; color: white;">
        {{ messagesNonLus }}
    </span>
</Link>

                            <!-- Admin uniquement -->
                            <Link v-if="$page.props.auth.user.type === 'administrateur'"
                                href="/dashboard"
                                style="color: #ffffff;" class="hover:opacity-80 transition flex items-center gap-1">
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
                                    <p style="color: #E8A93B;" class="leading-tight uppercase">
                                        {{ $page.props.auth.user.type }}
                                    </p>
                                </div>
                                <Link href="/logout" method="post" as="button"
                                    style="color: #ffffff;" class="ml-2 hover:opacity-80">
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

        <!-- Contenu -->
        <main>
            <slot />
        </main>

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
                        <li><Link href="/salles" style="color: white;">› Nos salles</Link></li>
                        <li><Link href="/login" style="color: white;">› Connexion</Link></li>
                        <li><Link href="/register" style="color: white;">› Inscription</Link></li>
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
import { Link, usePage, router } from '@inertiajs/vue3';
import { computed, onMounted } from 'vue';

const page = usePage();

const messagesNonLus = computed(() => page.props.messagesNonLus || 0);

// Rafraîchir les props toutes les 30 secondes pour mettre à jour les notifications
onMounted(() => {
    setInterval(() => {
        router.reload({ only: ['messagesNonLus'] });
    }, 30000);
});
</script>