<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { send as otpSend, verify as otpVerify } from '@/routes/otp/index';
import { login as staffLogin } from '@/routes/staff/index';
import type { Flash } from '@/types/auth';

const page = usePage<{ flash: Flash & { otp_sent?: boolean; otp_phone?: string } }>();
const flash = computed(() => page.props.flash as any);

const phoneForm = useForm({ phone: '' });
const otpForm = useForm({ phone: '', otp: '', name: '' });

const step = ref<'phone' | 'otp'>('phone');
const sentPhone = ref('');

function sendOtp() {
    phoneForm.post(otpSend.url(), {
        onSuccess: () => {
            sentPhone.value = phoneForm.phone;
            otpForm.phone = phoneForm.phone;
            step.value = 'otp';
        },
    });
}

function verifyOtp() {
    otpForm.post(otpVerify.url());
}

function goBack() {
    step.value = 'phone';
    otpForm.reset();
}
</script>

<template>
    <Head title="Login — VelichamKerala" />
    <AppLayout>
        <div class="flex min-h-[calc(100vh-64px)] items-center justify-center bg-night-950 halftone-bg py-12 px-4">
            <div class="w-full max-w-md">

                <!-- Header -->
                <div class="mb-8 text-center">
                    <div class="inline-flex h-20 w-20 items-center justify-center rounded-full bg-neon-yellow/15 border border-neon-yellow/30 text-4xl mb-4" style="box-shadow:0 0 24px rgba(250,204,21,0.2);">
                        💡
                    </div>
                    <div class="speech-bubble mx-auto mt-6 max-w-xs bg-night-900/90 px-5 py-3 text-center backdrop-blur-sm">
                        <p class="font-black text-base text-neon-yellow">
                            {{ step === 'phone' ? 'Report broken lights!' : 'Enter your OTP' }}
                        </p>
                        <p class="text-xs text-gray-500 mt-0.5">
                            {{ step === 'phone' ? 'Login with your mobile number' : 'Sent to your phone' }}
                        </p>
                    </div>
                </div>

                <div class="neon-card rounded-2xl p-7">

                    <!-- Step 1: Phone number -->
                    <div v-if="step === 'phone'">
                        <h1 class="mb-1 font-black text-2xl text-white">Citizen Login</h1>
                        <p class="mb-6 text-sm text-gray-500">Use your mobile number — no password needed.</p>

                        <form @submit.prevent="sendOtp" class="space-y-4">
                            <div>
                                <label class="mb-1.5 block font-bold text-xs text-gray-400 uppercase tracking-wide">Mobile Number *</label>
                                <div class="flex gap-2">
                                    <span class="flex items-center rounded-xl border border-white/15 bg-night-800 px-3 py-3 font-bold text-gray-500 text-sm">
                                        🇮🇳 +91
                                    </span>
                                    <input
                                        v-model="phoneForm.phone"
                                        type="tel"
                                        inputmode="numeric"
                                        pattern="[6-9][0-9]{9}"
                                        maxlength="10"
                                        required
                                        autofocus
                                        class="flex-1 rounded-xl border border-white/15 bg-night-800 px-4 py-3 font-medium text-white text-lg tracking-widest placeholder-gray-600 focus:border-neon-yellow/50 focus:outline-none"
                                        placeholder="9876543210"
                                    />
                                </div>
                                <p v-if="phoneForm.errors.phone" class="mt-1.5 text-xs font-semibold text-neon-red">{{ phoneForm.errors.phone }}</p>
                            </div>

                            <button
                                type="submit"
                                :disabled="phoneForm.processing || phoneForm.phone.length < 10"
                                class="w-full rounded-xl bg-neon-yellow py-3.5 font-black text-base text-night-900 hover:bg-yellow-300 disabled:opacity-50 transition-all"
                                style="box-shadow:0 0 16px rgba(250,204,21,0.25);"
                            >
                                {{ phoneForm.processing ? 'Sending OTP...' : 'Send OTP →' }}
                            </button>
                        </form>

                        <!-- Anonymous option -->
                        <div class="mt-6 pt-5 border-t border-white/8 text-center">
                            <p class="text-xs text-gray-600 mb-3">Don't want to login?</p>
                            <Link
                                href="/complaints/create"
                                class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-night-800 px-5 py-2 font-bold text-sm text-gray-400 hover:text-white hover:border-white/25 transition-colors"
                            >
                                Report anonymously →
                            </Link>
                        </div>

                        <!-- Staff login link -->
                        <div class="mt-4 text-center">
                            <Link :href="staffLogin.url()" class="text-xs text-gray-600 hover:text-neon-yellow transition-colors">
                                Officer / Admin login →
                            </Link>
                        </div>
                    </div>

                    <!-- Step 2: OTP input -->
                    <div v-else>
                        <button class="mb-4 flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-neon-yellow transition-colors" @click="goBack">
                            ← Change number
                        </button>

                        <h1 class="mb-1 font-black text-2xl text-white">Enter OTP</h1>
                        <p class="mb-5 text-sm text-gray-500">
                            Sent to <span class="font-bold text-white">+91 {{ sentPhone }}</span>
                        </p>

                        <!-- Dev notice -->
                        <div class="mb-5 rounded-xl border border-neon-amber/30 bg-neon-amber/8 px-4 py-3">
                            <p class="text-xs font-bold text-neon-amber">📱 Development Mode</p>
                            <p class="text-sm font-black text-white mt-0.5">Use code: <span class="text-2xl tracking-widest text-neon-yellow">8888</span></p>
                        </div>

                        <form @submit.prevent="verifyOtp" class="space-y-4">
                            <div>
                                <label class="mb-1.5 block font-bold text-xs text-gray-400 uppercase tracking-wide">4-digit OTP *</label>
                                <input
                                    v-model="otpForm.otp"
                                    type="text"
                                    inputmode="numeric"
                                    pattern="[0-9]{4}"
                                    maxlength="4"
                                    required
                                    autofocus
                                    class="w-full rounded-xl border border-white/15 bg-night-800 px-4 py-4 text-center font-black text-3xl tracking-[1em] text-neon-yellow focus:border-neon-yellow/50 focus:outline-none placeholder-gray-700"
                                    placeholder="••••"
                                />
                                <p v-if="otpForm.errors.otp" class="mt-1.5 text-xs font-semibold text-neon-red">{{ otpForm.errors.otp }}</p>
                            </div>

                            <div>
                                <label class="mb-1.5 block font-bold text-xs text-gray-400 uppercase tracking-wide">Your Name <span class="normal-case text-gray-600">(optional)</span></label>
                                <input
                                    v-model="otpForm.name"
                                    type="text"
                                    class="w-full rounded-xl border border-white/15 bg-night-800 px-4 py-3 font-medium text-white placeholder-gray-600 focus:border-neon-yellow/50 focus:outline-none"
                                    placeholder="Enter your name..."
                                />
                            </div>

                            <button
                                type="submit"
                                :disabled="otpForm.processing || otpForm.otp.length < 4"
                                class="w-full rounded-xl bg-neon-yellow py-3.5 font-black text-base text-night-900 hover:bg-yellow-300 disabled:opacity-50 transition-all"
                                style="box-shadow:0 0 16px rgba(250,204,21,0.25);"
                            >
                                {{ otpForm.processing ? 'Verifying...' : 'Verify & Login →' }}
                            </button>

                            <div class="text-center">
                                <button type="button" class="text-xs text-gray-600 hover:text-neon-yellow transition-colors" @click="goBack">
                                    Resend OTP
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
