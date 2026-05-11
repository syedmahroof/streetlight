<script setup lang="ts">
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useTrans } from '@/composables/useTrans';
import type { Auth, Flash } from '@/types/auth';
import FlashMessage from '@/components/FlashMessage.vue';
import { home, login, logout } from '@/routes/index';
import { index as reportsIndex, create as reportCreate } from '@/routes/complaints/index';
import { dashboard as representativeDashboard } from '@/routes/representative/index';
import { dashboard as adminDashboard } from '@/routes/admin/index';
import { login as staffLogin } from '@/routes/staff/index';
import { switchMethod as localeSwitch } from '@/routes/locale/index';

const page = usePage<{ auth: Auth; flash: Flash; locale: string }>();
const auth = computed(() => page.props.auth);
const flash = computed(() => page.props.flash);
const user = computed(() => auth.value?.user);
const locale = computed(() => page.props.locale ?? 'en');

const { t } = useTrans();
const mobileOpen = ref(false);
const localeForm = useForm({ locale: '' });

function switchLocale(lang: string) {
    localeForm.locale = lang;
    localeForm.post(localeSwitch.url());
}
</script>

<template>
    <div class="min-h-screen bg-night-950 text-white">
        <FlashMessage :flash="flash" />

        <!-- Navbar -->
        <nav class="sticky top-0 z-50 border-b border-neon-yellow/20 bg-night-900/95 backdrop-blur-md shadow-lg shadow-black/50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <!-- Logo -->
                    <Link :href="home.url()" class="flex items-center gap-2.5 font-black text-xl tracking-tight group">
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-neon-yellow text-night-900 text-lg font-black transition-all group-hover:scale-110" style="box-shadow:0 0 12px rgba(250,204,21,0.5);">
                            💡
                        </div>
                        <span class="hidden sm:block">
                            <span class="text-neon-yellow">Velicham</span><span class="text-white">Kerala</span>
                        </span>
                    </Link>

                    <!-- Desktop nav -->
                    <div class="hidden items-center gap-6 md:flex">
                        <Link :href="home.url()" class="font-semibold text-gray-300 hover:text-neon-yellow transition-colors text-sm">
                            🗺️ Live Map
                        </Link>
                        <Link :href="reportsIndex.url()" class="font-semibold text-gray-300 hover:text-neon-yellow transition-colors text-sm">
                            📋 Reports
                        </Link>

                        <!-- Language switcher -->
                        <div class="flex items-center rounded-lg border border-white/20 overflow-hidden bg-night-800">
                            <button
                                @click="switchLocale('en')"
                                :class="['px-3 py-1.5 text-xs font-bold transition-colors', locale === 'en' ? 'bg-neon-yellow text-night-900' : 'text-gray-400 hover:text-white']"
                            >EN</button>
                            <button
                                @click="switchLocale('ml')"
                                :class="['px-3 py-1.5 text-xs font-bold transition-colors border-l border-white/10', locale === 'ml' ? 'bg-neon-yellow text-night-900' : 'text-gray-400 hover:text-white']"
                            >മ</button>
                        </div>

                        <template v-if="user">
                            <Link
                                v-if="user.role === 'representative'"
                                :href="representativeDashboard.url()"
                                class="font-semibold text-gray-300 hover:text-neon-yellow transition-colors text-sm"
                            >Dashboard</Link>
                            <Link
                                v-if="user.role === 'admin'"
                                :href="adminDashboard.url()"
                                class="font-semibold text-gray-300 hover:text-neon-yellow transition-colors text-sm"
                            >Admin</Link>

                            <Link
                                :href="reportCreate.url()"
                                class="flex items-center gap-1.5 rounded-lg bg-neon-yellow px-4 py-2 font-bold text-night-900 text-sm hover:bg-yellow-300 transition-colors"
                                style="box-shadow:0 0 10px rgba(250,204,21,0.35);"
                            >
                                <span>+</span> Report Light
                            </Link>

                            <div class="flex items-center gap-2">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-night-700 border border-neon-yellow/30 font-bold text-sm text-neon-yellow">
                                    {{ user.name[0].toUpperCase() }}
                                </div>
                                <span class="font-medium text-sm text-gray-300">{{ user.name }}</span>
                            </div>

                            <Link
                                :href="logout.url()"
                                method="post"
                                as="button"
                                class="rounded-lg border border-white/20 px-3 py-1.5 text-xs font-semibold text-gray-400 hover:border-red-400/50 hover:text-red-400 transition-colors"
                            >Logout</Link>
                        </template>
                        <template v-else>
                            <Link :href="reportCreate.url()" class="font-semibold text-gray-300 hover:text-neon-yellow transition-colors text-sm">
                                Report Light
                            </Link>
                            <Link
                                :href="login.url()"
                                class="rounded-lg bg-neon-yellow px-4 py-2 font-bold text-night-900 text-sm hover:bg-yellow-300 transition-colors"
                            >Login</Link>
                        </template>
                    </div>

                    <!-- Mobile menu button -->
                    <button
                        class="md:hidden p-2 rounded-lg border border-white/20 text-gray-300 hover:text-neon-yellow"
                        @click="mobileOpen = !mobileOpen"
                    >
                        <svg v-if="!mobileOpen" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile menu -->
            <div v-if="mobileOpen" class="border-t border-white/10 bg-night-900 px-4 py-4 md:hidden">
                <div class="flex flex-col gap-3">
                    <Link :href="home.url()" class="font-semibold text-gray-300 text-sm" @click="mobileOpen = false">🗺️ Live Map</Link>
                    <Link :href="reportsIndex.url()" class="font-semibold text-gray-300 text-sm" @click="mobileOpen = false">📋 Reports</Link>

                    <div class="flex items-center gap-2 py-1">
                        <span class="text-xs font-bold text-gray-500">Language:</span>
                        <div class="flex items-center rounded-lg border border-white/20 overflow-hidden bg-night-800">
                            <button @click="switchLocale('en')" :class="['px-3 py-1.5 text-xs font-bold', locale === 'en' ? 'bg-neon-yellow text-night-900' : 'text-gray-400']">EN</button>
                            <button @click="switchLocale('ml')" :class="['px-3 py-1.5 text-xs font-bold border-l border-white/10', locale === 'ml' ? 'bg-neon-yellow text-night-900' : 'text-gray-400']">മ</button>
                        </div>
                    </div>

                    <template v-if="user">
                        <Link
                            :href="reportCreate.url()"
                            class="rounded-lg bg-neon-yellow px-4 py-2 text-center font-bold text-night-900 text-sm"
                            @click="mobileOpen = false"
                        >+ Report Light</Link>
                        <Link
                            :href="logout.url()"
                            method="post"
                            as="button"
                            class="rounded-lg border border-white/20 px-3 py-2 text-xs font-semibold text-gray-400 text-center w-full"
                        >Logout ({{ user.name }})</Link>
                    </template>
                    <template v-else>
                        <Link :href="reportCreate.url()" class="font-semibold text-gray-300 text-sm" @click="mobileOpen = false">Report a Light</Link>
                        <Link :href="login.url()" class="rounded-lg bg-neon-yellow px-4 py-2 text-center font-bold text-night-900 text-sm" @click="mobileOpen = false">Login</Link>
                    </template>
                </div>
            </div>
        </nav>

        <!-- Main slot -->
        <main>
            <slot />
        </main>

        <!-- Footer -->
        <footer class="border-t border-neon-yellow/10 bg-night-900 py-10">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                    <div>
                        <div class="mb-3 flex items-center gap-2 font-black text-xl">
                            <span class="text-2xl">💡</span>
                            <span><span class="text-neon-yellow">Velicham</span><span class="text-white">Kerala</span></span>
                        </div>
                        <p class="text-sm text-gray-500">Community-powered street light monitoring for Kerala. Together we light every street.</p>
                    </div>
                    <div>
                        <h3 class="mb-3 font-bold text-neon-yellow/70 text-xs uppercase tracking-wider">Platform</h3>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li><Link :href="home.url()" class="hover:text-neon-yellow transition-colors">Live Map</Link></li>
                            <li><Link :href="reportsIndex.url()" class="hover:text-neon-yellow transition-colors">View Reports</Link></li>
                            <li><Link :href="reportCreate.url()" class="hover:text-neon-yellow transition-colors">Report a Light</Link></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="mb-3 font-bold text-neon-yellow/70 text-xs uppercase tracking-wider">Officials</h3>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li><Link :href="staffLogin.url()" class="hover:text-neon-yellow transition-colors">Officer Login</Link></li>
                            <li><span>Kerala KSEB</span></li>
                            <li><span>Local Self Government</span></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-8 border-t border-white/5 pt-6 text-center text-xs text-gray-600">
                    © {{ new Date().getFullYear() }} VelichamKerala — Built by the community, for the community.
                </div>
            </div>
        </footer>
    </div>
</template>
