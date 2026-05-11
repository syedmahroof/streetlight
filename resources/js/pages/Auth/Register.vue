<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { login } from '@/routes/index';
</script>

<template>
    <Head title="Register" />
    <AppLayout>
        <div class="flex min-h-screen items-center justify-center bg-night-950 py-12 px-4">
            <div class="w-full max-w-md text-center">
                <div class="inline-block text-8xl mb-6">💡</div>
                <div class="neon-card rounded-3xl p-8">
                    <h1 class="font-black text-3xl text-white mb-3">No Registration Needed!</h1>
                    <p class="text-night-300 mb-6">
                        Citizens log in with just their mobile number — no password, no account creation.
                    </p>
                    <Link
                        :href="login.url()"
                        class="inline-block w-full rounded-2xl bg-neon-yellow px-8 py-4 font-black text-lg text-night-950 hover:bg-yellow-300 transition-colors"
                        style="box-shadow:0 0 20px rgba(250,204,21,0.3);"
                    >
                        Login with Mobile OTP →
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
