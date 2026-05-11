<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { login as citizenLogin } from '@/routes/index';
import { store } from '@/routes/staff/login/index';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

function submit() {
    form.post(store.url(), { onFinish: () => form.reset('password') });
}
</script>

<template>
    <Head title="Officer Login — VelichamKerala" />
    <AppLayout>
        <div class="flex min-h-[calc(100vh-64px)] items-center justify-center bg-night-950 halftone-bg py-12 px-4">
            <div class="w-full max-w-md">
                <!-- Header -->
                <div class="mb-8 text-center">
                    <div class="inline-flex h-18 w-18 items-center justify-center rounded-full bg-neon-yellow/12 border border-neon-yellow/25 text-4xl mb-4 p-5" style="box-shadow:0 0 20px rgba(250,204,21,0.15);">
                        🏛️
                    </div>
                    <h2 class="font-black text-xl text-white mt-3">Officer / Admin Portal</h2>
                    <p class="text-sm text-gray-500 mt-1">VelichamKerala maintenance dashboard</p>
                </div>

                <div class="neon-card rounded-2xl p-7">
                    <h1 class="mb-5 font-black text-2xl text-white">Staff Login</h1>

                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <label class="mb-1.5 block font-bold text-xs text-gray-400 uppercase tracking-wide">Email</label>
                            <input
                                v-model="form.email"
                                type="email"
                                autocomplete="email"
                                required
                                class="w-full rounded-xl border border-white/15 bg-night-800 px-4 py-3 font-medium text-white placeholder-gray-600 focus:border-neon-yellow/50 focus:outline-none"
                                placeholder="officer@example.com"
                            />
                            <p v-if="form.errors.email" class="mt-1 text-xs font-semibold text-neon-red">{{ form.errors.email }}</p>
                        </div>

                        <div>
                            <label class="mb-1.5 block font-bold text-xs text-gray-400 uppercase tracking-wide">Password</label>
                            <input
                                v-model="form.password"
                                type="password"
                                autocomplete="current-password"
                                required
                                class="w-full rounded-xl border border-white/15 bg-night-800 px-4 py-3 font-medium text-white placeholder-gray-600 focus:border-neon-yellow/50 focus:outline-none"
                                placeholder="••••••••"
                            />
                            <p v-if="form.errors.password" class="mt-1 text-xs font-semibold text-neon-red">{{ form.errors.password }}</p>
                        </div>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input v-model="form.remember" type="checkbox" class="h-4 w-4 rounded border border-white/20 accent-neon-yellow" />
                            <span class="text-sm font-medium text-gray-400">Remember me</span>
                        </label>

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full rounded-xl bg-neon-yellow py-3.5 font-black text-base text-night-900 hover:bg-yellow-300 disabled:opacity-50 transition-all"
                            style="box-shadow:0 0 14px rgba(250,204,21,0.2);"
                        >
                            {{ form.processing ? 'Logging in...' : 'Login →' }}
                        </button>
                    </form>

                    <div class="mt-5 pt-5 border-t border-white/8 text-center">
                        <p class="text-xs text-gray-600">
                            Are you a citizen?
                            <Link :href="citizenLogin.url()" class="font-bold text-neon-yellow hover:underline">Login with mobile OTP →</Link>
                        </p>
                    </div>

                    <div class="mt-4 rounded-xl border border-white/8 bg-night-800/50 p-4 text-xs text-gray-600">
                        <p class="font-bold text-gray-500 mb-1">Demo accounts:</p>
                        <p>Rep: rep1@example.com / password</p>
                        <p>Admin: admin@example.com / password</p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
