<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { store } from '@/routes/register';

defineProps<{
    passwordRules: string;
}>();

defineOptions({
    layout: {
        title: 'Create an account',
        description: 'Enter your details below to create your account',
    },
});
</script>

<template>
    <div class="min-h-screen bg-slate-950 flex items-center justify-center px-4">

        <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl">

            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white">
                    Criar Conta
                </h1>

                <p class="text-slate-400 mt-2">
                    Bem-vindo ao AI Chat
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-4">

                <input
                    v-model="form.name"
                    placeholder="Nome"
                    class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white"
                />

                <input
                    v-model="form.email"
                    placeholder="Email"
                    class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white"
                />

                <input
                    v-model="form.password"
                    type="password"
                    placeholder="Password"
                    class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white"
                />

                <input
                    v-model="form.password_confirmation"
                    type="password"
                    placeholder="Confirmar Password"
                    class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white"
                />

                <button
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-medium"
                >
                    Criar Conta
                </button>

            </form>

            <div class="text-center mt-6">
                <Link
                    href="/login"
                    class="text-blue-400 hover:text-blue-300"
                >
                    Já tenho conta
                </Link>
            </div>

        </div>

    </div>
</template>
