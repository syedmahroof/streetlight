<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import type { Complaint, Representative } from '@/types/auth';
import { index as repsIndex } from '@/routes/representatives/index';
import { create as complaintsCreate } from '@/routes/complaints/index';
import { useTrans } from '@/composables/useTrans';

const props = defineProps<{
    representative: Representative;
    stats: {
        total: number; pending: number; acknowledged: number;
        in_progress: number; resolved: number; rejected: number;
        resolution_rate: number;
    };
    recentComplaints: Complaint[];
}>();

const { t } = useTrans();
const page = usePage<{ locale: string }>();
const locale = computed(() => page.props.locale ?? 'en');

const rep = computed(() => props.representative);

function rateColor(rate: number) {
    if (rate >= 75) return 'text-neon-green';
    if (rate >= 40) return 'text-neon-amber';
    return 'text-neon-red';
}

function rateBorderColor(rate: number) {
    if (rate >= 75) return 'border-neon-green';
    if (rate >= 40) return 'border-neon-amber';
    return 'border-neon-red';
}

function rateBg(rate: number) {
    if (rate >= 75) return 'bg-neon-green';
    if (rate >= 40) return 'bg-neon-amber';
    return 'bg-neon-red';
}

const statItems = computed(() => [
    { key: 'total',       label: 'Total',       value: props.stats.total,        color: 'text-white',        border: 'border-night-700' },
    { key: 'pending',     label: 'Reported',    value: props.stats.pending,      color: 'text-neon-red',     border: 'border-neon-red/40' },
    { key: 'in_progress', label: 'In Repair',   value: props.stats.in_progress,  color: 'text-neon-amber',   border: 'border-neon-amber/40' },
    { key: 'resolved',    label: 'Fixed',       value: props.stats.resolved,     color: 'text-neon-green',   border: 'border-neon-green/40' },
    { key: 'rejected',    label: 'Invalid',     value: props.stats.rejected,     color: 'text-night-400',    border: 'border-night-600' },
]);
</script>

<template>
    <Head :title="rep.user?.name ?? 'Officer Profile'" />
    <AppLayout>
        <!-- Profile header -->
        <div class="border-b border-neon-yellow/20 bg-night-900 py-12">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                <Link :href="repsIndex.url()" class="mb-6 inline-flex items-center gap-1 text-sm font-bold text-night-400 hover:text-neon-yellow transition-colors">
                    ← Maintenance Officers
                </Link>

                <div class="mt-4 flex flex-wrap items-center gap-6">
                    <!-- Avatar -->
                    <div class="flex h-24 w-24 items-center justify-center rounded-full border-2 border-neon-yellow/60 bg-night-800 text-4xl font-black text-neon-yellow shadow-[0_0_20px_rgba(250,204,21,0.3)]">
                        {{ rep.user?.name?.[0]?.toUpperCase() }}
                    </div>

                    <!-- Info -->
                    <div class="flex-1">
                        <h1 class="font-black text-4xl text-white">{{ rep.user?.name }}</h1>
                        <p class="mt-1 text-lg text-night-300">
                            Maintenance Officer ·
                            {{ locale === 'ml' ? (rep.constituency?.name_ml ?? rep.constituency?.name) : rep.constituency?.name }}
                        </p>
                        <p class="text-sm text-night-400">
                            {{ locale === 'ml' ? (rep.constituency?.district?.name_ml ?? rep.constituency?.district?.name) : rep.constituency?.district?.name }}
                        </p>
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <span v-if="rep.constituency?.number" class="rounded-full border border-night-600 px-2.5 py-0.5 text-xs font-semibold text-night-300">
                                Zone {{ rep.constituency.number }}
                            </span>
                            <span class="rounded-full border border-neon-yellow/30 bg-neon-yellow/10 px-2.5 py-0.5 text-xs font-semibold text-neon-yellow">
                                ⚡ KSEB Officer
                            </span>
                        </div>
                    </div>

                    <!-- Fix rate ring -->
                    <div class="hidden sm:flex flex-col items-center gap-1">
                        <div class="relative flex h-24 w-24 items-center justify-center rounded-full border-4" :class="rateBorderColor(stats.resolution_rate)">
                            <span class="font-black text-2xl" :class="rateColor(stats.resolution_rate)">
                                {{ stats.resolution_rate }}%
                            </span>
                        </div>
                        <span class="text-xs font-semibold text-night-400">Fix Rate</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-night-950 min-h-screen">
            <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8 space-y-8">

                <!-- Stats row -->
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                    <div
                        v-for="s in statItems"
                        :key="s.key"
                        class="rounded-2xl border bg-night-900 p-4 text-center"
                        :class="s.border"
                    >
                        <div class="font-black text-3xl" :class="s.color">{{ s.value }}</div>
                        <div class="mt-1 text-xs font-semibold text-night-400">{{ s.label }}</div>
                    </div>
                </div>

                <!-- Fix rate progress bar -->
                <div class="neon-card rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="font-bold text-night-200">Fix Rate</span>
                        <span class="font-black text-xl" :class="rateColor(stats.resolution_rate)">{{ stats.resolution_rate }}%</span>
                    </div>
                    <div class="h-3 w-full overflow-hidden rounded-full bg-night-800">
                        <div
                            class="h-full rounded-full transition-all duration-700"
                            :class="rateBg(stats.resolution_rate)"
                            :style="{ width: `${stats.resolution_rate}%` }"
                        />
                    </div>
                    <div class="mt-2 flex justify-between text-xs text-night-500">
                        <span>0%</span>
                        <span>50%</span>
                        <span>100%</span>
                    </div>
                </div>

                <!-- About + Contact -->
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div class="neon-card rounded-2xl p-6">
                        <h2 class="mb-3 font-black text-lg text-white">👤 About</h2>
                        <p class="text-night-300 leading-relaxed">
                            {{ locale === 'ml' ? (rep.bio_ml ?? rep.bio ?? 'No bio available.') : (rep.bio ?? 'No bio available.') }}
                        </p>
                    </div>

                    <div class="neon-card rounded-2xl p-6">
                        <h2 class="mb-3 font-black text-lg text-white">📞 Contact</h2>
                        <div class="space-y-3 text-sm">
                            <div v-if="rep.office_address" class="flex gap-3">
                                <span class="text-lg">🏢</span>
                                <div>
                                    <div class="font-bold text-night-400 text-xs uppercase">Office</div>
                                    <div class="text-night-200">{{ rep.office_address }}</div>
                                </div>
                            </div>
                            <div v-if="rep.office_phone" class="flex gap-3">
                                <span class="text-lg">📱</span>
                                <div>
                                    <div class="font-bold text-night-400 text-xs uppercase">Phone</div>
                                    <div class="text-night-200">{{ rep.office_phone }}</div>
                                </div>
                            </div>
                            <div v-if="!rep.office_address && !rep.office_phone" class="text-night-500 italic">
                                Contact information not available.
                            </div>
                        </div>

                        <div class="mt-5">
                            <Link
                                :href="complaintsCreate.url()"
                                class="inline-block w-full rounded-xl bg-neon-yellow py-3 text-center font-bold text-night-950 hover:bg-yellow-300 transition-colors"
                            >
                                💡 Report a Street Light
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Recent Reports -->
                <div class="neon-card rounded-2xl p-6">
                    <h2 class="mb-6 font-black text-xl text-white">📋 Recent Reports Handled</h2>

                    <div v-if="recentComplaints.length" class="divide-y divide-night-800">
                        <div
                            v-for="c in recentComplaints"
                            :key="c.id"
                            class="flex items-start gap-4 py-4 first:pt-0 last:pb-0"
                        >
                            <span class="text-xl mt-0.5">{{ c.category?.icon ?? '💡' }}</span>
                            <div class="flex-1 min-w-0">
                                <div class="font-semibold text-night-100 truncate">{{ c.title }}</div>
                                <div class="text-xs text-night-400 mt-0.5 flex items-center gap-2">
                                    <span>{{ c.user?.name ?? 'Anonymous' }}</span>
                                    <span>·</span>
                                    <span>{{ new Date(c.created_at).toLocaleDateString(locale === 'ml' ? 'ml-IN' : 'en-IN') }}</span>
                                    <span v-if="c.pole_number" class="rounded bg-night-800 px-1.5 py-0.5 font-mono text-neon-yellow">
                                        {{ c.pole_number }}
                                    </span>
                                </div>
                            </div>
                            <StatusBadge :status="c.status" />
                        </div>
                    </div>

                    <div v-else class="py-10 text-center">
                        <div class="text-4xl mb-3">📭</div>
                        <p class="text-night-400">No reports assigned yet.</p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
