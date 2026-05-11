<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Representative } from '@/types/auth';
import { show as repShow } from '@/routes/representatives/index';
import { create as complaintsCreate } from '@/routes/complaints/index';
import { useTrans } from '@/composables/useTrans';

defineProps<{ representatives: Representative[] }>();

const { t } = useTrans();
const page = usePage<{ locale: string }>();
const locale = computed(() => page.props.locale ?? 'en');

function rateColor(rate: number) {
    if (rate >= 75) return 'text-green-400';
    if (rate >= 40) return 'text-amber-400';
    return 'text-red-400';
}

function rateBg(rate: number) {
    if (rate >= 75) return 'bg-green-500';
    if (rate >= 40) return 'bg-amber-500';
    return 'bg-red-500';
}
</script>

<template>
    <Head :title="t('perf.page_title')" />
    <AppLayout>
        <!-- Header -->
        <div class="border-b border-neon-yellow/15 bg-night-900 py-10">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
                <div class="inline-block rounded-full border border-neon-yellow/25 bg-neon-yellow/10 px-4 py-1 text-xs font-black uppercase tracking-widest text-neon-yellow mb-3">
                    🏆 Officer Performance
                </div>
                <h1 class="font-black text-3xl text-white">Maintenance Officers</h1>
                <p class="mt-2 text-sm text-gray-500">Area-wise repair performance across Kerala</p>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

            <!-- Summary cards -->
            <div class="mb-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
                <div class="neon-card rounded-2xl p-4 text-center">
                    <div class="font-black text-3xl text-white">{{ representatives.length }}</div>
                    <div class="mt-0.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Officers</div>
                </div>
                <div class="neon-card rounded-2xl p-4 text-center" style="border-color:rgba(34,197,94,0.2);">
                    <div class="font-black text-3xl text-neon-green">
                        {{ representatives.filter(r => (r.resolution_rate ?? 0) >= 75).length }}
                    </div>
                    <div class="mt-0.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">High Performers</div>
                </div>
                <div class="neon-card rounded-2xl p-4 text-center">
                    <div class="font-black text-3xl text-white">
                        {{ representatives.reduce((s, r) => s + (r.complaints_count ?? 0), 0) }}
                    </div>
                    <div class="mt-0.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Total Reports</div>
                </div>
                <div class="neon-card rounded-2xl p-4 text-center" style="border-color:rgba(34,197,94,0.2);">
                    <div class="font-black text-3xl text-neon-green">
                        {{ representatives.reduce((s, r) => s + (r.resolved_count ?? 0), 0) }}
                    </div>
                    <div class="mt-0.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Fixed</div>
                </div>
            </div>

            <!-- Leaderboard table -->
            <div class="neon-card rounded-2xl overflow-hidden">
                <div class="border-b border-white/8 px-5 py-3">
                    <h2 class="font-black text-sm text-white uppercase tracking-wide">🏆 Repair Leaderboard</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-white/8 bg-night-800/40 text-xs font-black uppercase tracking-wide text-gray-500">
                                <th class="px-4 py-3 text-left">{{ t('perf.rank') }}</th>
                                <th class="px-4 py-3 text-left">{{ t('perf.name') }}</th>
                                <th class="px-4 py-3 text-left hidden sm:table-cell">{{ t('perf.constituency') }}</th>
                                <th class="px-4 py-3 text-center">{{ t('perf.total') }}</th>
                                <th class="px-4 py-3 text-center hidden sm:table-cell">{{ t('perf.resolved') }}</th>
                                <th class="px-4 py-3 text-center hidden sm:table-cell">{{ t('perf.pending') }}</th>
                                <th class="px-4 py-3 text-center">{{ t('perf.rate') }}</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(rep, i) in representatives"
                                :key="rep.id"
                                class="border-b border-white/5 hover:bg-white/3 transition-colors"
                            >
                                <!-- Rank -->
                                <td class="px-4 py-3">
                                    <span
                                        class="inline-flex h-7 w-7 items-center justify-center rounded-full text-sm font-black"
                                        :class="i === 0 ? 'bg-neon-yellow text-night-900' : i === 1 ? 'bg-gray-500/30 text-gray-300' : i === 2 ? 'bg-amber-700/30 text-amber-400' : 'bg-night-700 text-gray-500'"
                                    >
                                        {{ i === 0 ? '🥇' : i === 1 ? '🥈' : i === 2 ? '🥉' : i + 1 }}
                                    </span>
                                </td>

                                <!-- Name + type -->
                                <td class="px-4 py-3">
                                    <div class="font-bold text-sm text-white">{{ rep.user?.name }}</div>
                                    <div class="text-xs text-gray-600 mt-0.5">{{ rep.constituency?.type?.toUpperCase() }}</div>
                                </td>

                                <!-- Constituency -->
                                <td class="px-4 py-3 hidden sm:table-cell">
                                    <div class="text-sm text-gray-300">
                                        {{ locale === 'ml' ? (rep.constituency?.name_ml ?? rep.constituency?.name) : rep.constituency?.name }}
                                    </div>
                                    <div class="text-xs text-gray-600">
                                        {{ locale === 'ml' ? (rep.constituency?.district?.name_ml ?? rep.constituency?.district?.name) : rep.constituency?.district?.name }}
                                    </div>
                                </td>

                                <!-- Total -->
                                <td class="px-4 py-3 text-center">
                                    <span class="font-bold text-white">{{ rep.complaints_count ?? 0 }}</span>
                                </td>

                                <!-- Resolved -->
                                <td class="px-4 py-3 text-center hidden sm:table-cell">
                                    <span class="font-bold text-neon-green">{{ rep.resolved_count ?? 0 }}</span>
                                </td>

                                <!-- Pending -->
                                <td class="px-4 py-3 text-center hidden sm:table-cell">
                                    <span class="font-bold text-neon-amber">{{ rep.pending_count ?? 0 }}</span>
                                </td>

                                <!-- Rate -->
                                <td class="px-4 py-3 text-center">
                                    <div class="flex flex-col items-center gap-1">
                                        <span class="font-black text-sm" :class="rateColor(rep.resolution_rate ?? 0)">
                                            {{ rep.resolution_rate ?? 0 }}%
                                        </span>
                                        <div class="h-1 w-14 rounded-full bg-night-700 overflow-hidden">
                                            <div
                                                class="h-full rounded-full transition-all"
                                                :class="rateBg(rep.resolution_rate ?? 0)"
                                                :style="{ width: `${rep.resolution_rate ?? 0}%` }"
                                            />
                                        </div>
                                    </div>
                                </td>

                                <!-- Profile link -->
                                <td class="px-4 py-3 text-right">
                                    <Link
                                        :href="repShow.url(rep.id)"
                                        class="rounded-lg border border-neon-yellow/25 bg-neon-yellow/8 px-3 py-1.5 text-xs font-bold text-neon-yellow hover:bg-neon-yellow/15 transition-colors whitespace-nowrap"
                                    >View Profile</Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="!representatives.length" class="py-12 text-center text-sm text-gray-600">
                    No officers found.
                </div>
            </div>

            <!-- CTA -->
            <div class="mt-8 text-center">
                <Link
                    :href="complaintsCreate.url()"
                    class="inline-block rounded-xl bg-neon-yellow px-8 py-3.5 font-black text-night-900 hover:bg-yellow-300 transition-colors"
                    style="box-shadow:0 0 16px rgba(250,204,21,0.25);"
                >
                    📍 Report a Broken Light
                </Link>
            </div>
        </div>
    </AppLayout>
</template>
