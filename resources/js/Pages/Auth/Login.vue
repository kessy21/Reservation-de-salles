<template>
    <Head title="Connexion" />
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
    <div class="max-w-xl w-full bg-white p-10 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold text-center mb-8 flex items-center justify-center gap-2">
                    → Connexion
                </h2>

                <div v-if="status" class="mb-4 p-3 bg-green-100 text-green-700 rounded text-sm">
                    {{ status }}
                </div>

                <form @submit.prevent="submit">
                    <div class="mb-5">
                        <label class="flex items-center gap-1 text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">
                            ✉️ Email
                        </label>
                        <input v-model="form.email" type="email" required autofocus
                            class="w-full bg-blue-50 border-0 rounded-md p-3 focus:ring-2 focus:ring-gold">
                        <div v-if="form.errors.email" class="text-red-500 text-sm mt-1">
                            {{ form.errors.email }}
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="flex items-center gap-1 text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">
                            🔒 Mot de passe
                        </label>
                        <input v-model="form.password" type="password" required
                            class="w-full bg-blue-50 border-0 rounded-md p-3 focus:ring-2 focus:ring-gold">
                        <div v-if="form.errors.password" class="text-red-500 text-sm mt-1">
                            {{ form.errors.password }}
                        </div>
                    </div>

                    <div class="flex items-center justify-between mb-6 text-sm">
                        <label class="flex items-center gap-2">
                            <input v-model="form.remember" type="checkbox" class="rounded">
                            Se souvenir de moi
                        </label>
                        <Link v-if="canResetPassword" href="/forgot-password" class="text-marine hover:underline">
                            Mot de passe oublié ?
                        </Link>
                    </div>

                    <button type="submit" :disabled="form.processing"
                        class="w-full bg-marine text-white py-3 rounded-md font-semibold hover:bg-marine-light transition flex items-center justify-center gap-2 disabled:opacity-50">
                        → Se connecter
                    </button>

                    <p class="mt-6 text-center text-sm text-gray-600">
                        Pas encore de compte ?
                        <Link href="/register" class="text-marine font-semibold hover:underline">S'inscrire</Link>
                    </p>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link, useForm, Head } from '@inertiajs/vue3';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>