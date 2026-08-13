<template>
    <Head title="Inscription" />
    <div class="min-h-screen bg-gray-50">
        <!-- Navigation -->
        <nav style="background-color: #0F1B3C;" class="shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <Link href="/" class="flex items-center gap-2 text-xl font-bold" style="color: #ffffff;">
                <span class="bg-gold w-8 h-8 rounded flex items-center justify-center text-sm" style="color: #0F1B3C;">🏢</span>
                <span style="color: #ffffff;">Élite Offices</span>
            </Link>
            <div class="flex items-center space-x-4">
                <Link href="/salles" style="color: #ffffff;" class="hover:text-gold transition flex items-center gap-1">
                    🔍 Salles
                </Link>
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
            </div>
        </div>
    </div>
</nav>
        <!-- Formulaire -->
        <div class="flex items-center justify-center py-16 px-4">
    <div class="max-w-4xl w-full bg-white p-10 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold text-center mb-8 flex items-center justify-center gap-2">
                    + Inscription
                </h2>

                <form @submit.prevent="submit">
                    <div class="grid grid-cols-2 gap-4 mb-5">
                        <div>
                            <label class="flex items-center gap-1 text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">
                                👤 Nom
                            </label>
                            <input v-model="form.nom" type="text" required placeholder="Votre nom"
                                class="w-full bg-gray-50 border-0 rounded-md p-3 focus:ring-2 focus:ring-gold placeholder:text-gray-400">
                            <div v-if="form.errors.nom" class="text-red-500 text-sm mt-1">
                                {{ form.errors.nom }}
                            </div>
                        </div>
                        <div>
                            <label class="flex items-center gap-1 text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">
                                👤 Prénom
                            </label>
                            <input v-model="form.prenom" type="text" required placeholder="Votre prénom"
                                class="w-full bg-gray-50 border-0 rounded-md p-3 focus:ring-2 focus:ring-gold placeholder:text-gray-400">
                            <div v-if="form.errors.prenom" class="text-red-500 text-sm mt-1">
                                {{ form.errors.prenom }}
                            </div>
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="flex items-center gap-1 text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">
                            ✉️ Email
                        </label>
                        <input v-model="form.email" type="email" required
                            class="w-full bg-blue-50 border-0 rounded-md p-3 focus:ring-2 focus:ring-gold">
                        <div v-if="form.errors.email" class="text-red-500 text-sm mt-1">
                            {{ form.errors.email }}
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="flex items-center gap-1 text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">
                            📞 Téléphone
                        </label>
                        <input v-model="form.telephone" type="tel" required placeholder="6XXXXXXXX"
                            class="w-full bg-gray-50 border-0 rounded-md p-3 focus:ring-2 focus:ring-gold placeholder:text-gray-400">
                        <div v-if="form.errors.telephone" class="text-red-500 text-sm mt-1">
                            {{ form.errors.telephone }}
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="flex items-center gap-1 text-sm font-bold text-gray-700 uppercase tracking-wide mb-3">
                            👥 Type de compte
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="border-2 rounded-lg p-4 cursor-pointer transition"
                                :class="form.type === 'client' ? 'border-marine bg-blue-50' : 'border-gray-200'">
                                <div class="flex items-start gap-2">
                                    <input v-model="form.type" type="radio" value="client" class="mt-1">
                                    <div>
                                        <p class="font-bold text-sm">👤 CLIENT</p>
                                        <p class="text-xs text-gray-500">Réserver des salles</p>
                                    </div>
                                </div>
                            </label>
                            <label class="border-2 rounded-lg p-4 cursor-pointer transition"
                                :class="form.type === 'administrateur' ? 'border-gold bg-yellow-50' : 'border-gray-200'">
                                <div class="flex items-start gap-2">
                                    <input v-model="form.type" type="radio" value="administrateur" class="mt-1">
                                    <div>
                                        <p class="font-bold text-sm">👑 ADMINISTRATEUR</p>
                                        <p class="text-xs text-gray-500">Gérer les salles et réservations</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="flex items-center gap-1 text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">
                            🔒 Mot de passe
                        </label>
                        <input v-model="form.password" type="password" required
                            class="w-full bg-gray-50 border-0 rounded-md p-3 focus:ring-2 focus:ring-gold">
                        <div v-if="form.errors.password" class="text-red-500 text-sm mt-1">
                            {{ form.errors.password }}
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="flex items-center gap-1 text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">
                            ✅ Confirmer le mot de passe
                        </label>
                        <input v-model="form.password_confirmation" type="password" required
                            placeholder="Confirmez votre mot de passe"
                            class="w-full bg-gray-50 border-0 rounded-md p-3 focus:ring-2 focus:ring-gold placeholder:text-gray-400">
                    </div>

                    <button type="submit" :disabled="form.processing"
                        class="w-full bg-marine text-white py-3 rounded-md font-semibold hover:bg-marine-light transition flex items-center justify-center gap-2 disabled:opacity-50">
                        + S'inscrire
                    </button>

                    <p class="mt-6 text-center text-sm text-gray-600">
                        Déjà un compte ?
                        <Link href="/login" class="text-marine font-semibold hover:underline">Se connecter</Link>
                    </p>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link, useForm, Head } from '@inertiajs/vue3';

const form = useForm({
    nom: '',
    prenom: '',
    email: '',
    telephone: '',
    password: '',
    password_confirmation: '',
    type: 'client'
});

const submit = () => {
    form.post('/register');
};
</script>