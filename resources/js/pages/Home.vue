<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import ClientOnly from '@/components/ClientOnly.vue';
import StreetLightMap from '@/components/StreetLightMap.vue';
import type { MapMarker } from '@/components/StreetLightMap.vue';
import type { Complaint, District } from '@/types/auth';
import { create as reportCreate, index as reportsIndex } from '@/routes/complaints/index';

const props = defineProps<{
    stats: { total: number; broken: number; under_repair: number; fixed: number; districts: number };
    recentReports: Complaint[];
    topReports: Complaint[];
    markers: MapMarker[];
    districts: District[];
}>();

const filterColor = ref<'all' | 'red' | 'amber' | 'green'>('all');
const selectedDistrict = ref<number | null>(null);
const showDistrictMenu = ref(false);

const filteredMarkers = computed(() => {
    let list = props.markers;
    if (filterColor.value !== 'all') {
        list = list.filter(m => m.marker_color === filterColor.value);
    }
    if (selectedDistrict.value !== null) {
        list = list.filter(m => m.district_id === selectedDistrict.value);
    }
    return list;
});

const selectedDistrictName = computed(() => {
    if (!selectedDistrict.value) { return 'All Districts'; }
    return props.districts.find(d => d.id === selectedDistrict.value)?.name ?? 'All Districts';
});

function selectDistrict(id: number | null) {
    selectedDistrict.value = id;
    showDistrictMenu.value = false;
}

const statusLabelMap: Record<string, string> = {
    pending: 'Reported', acknowledged: 'Verified',
    in_progress: 'Under Repair', resolved: 'Fixed', rejected: 'Invalid',
};

function statusLabel(s: string): string {
    return statusLabelMap[s] ?? s;
}

function timeAgo(date: string): string {
    const diff = Date.now() - new Date(date).getTime();
    const days = Math.floor(diff / 86400000);
    if (days === 0) { return 'Today'; }
    if (days === 1) { return 'Yesterday'; }
    if (days < 30) { return `${days}d ago`; }
    return `${Math.floor(days / 30)}mo ago`;
}

const statusDotColor: Record<string, string> = {
    pending: 'bg-red-500', acknowledged: 'bg-amber-400',
    in_progress: 'bg-purple-500', resolved: 'bg-green-500', rejected: 'bg-gray-500',
};
</script>

<template>
    <Head title="VelichamKerala — Live Street Light Map" />
    <AppLayout>

        <!-- ── HERO: Full-screen map ─────────────────────────────────────── -->
        <section class="relative" style="height:calc(100vh - 64px);min-height:480px;">
            <!-- Map fills the section -->
            <div class="absolute inset-0">
                <ClientOnly>
                    <StreetLightMap
                        :markers="filteredMarkers"
                        height="100%"
                        :interactive="true"
                    />
                </ClientOnly>
            </div>

            <!-- Floating title card (top-left) -->
            <div class="absolute top-4 left-4 z-[400]" style="max-width:300px;">
                <div class="speech-bubble rounded-2xl bg-night-900/95 px-5 py-4 backdrop-blur-md">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-2xl">💡</span>
                        <h1 class="font-black text-lg text-neon-yellow leading-tight">Kerala Street Lights</h1>
                    </div>
                    <p class="text-xs text-gray-400">Live community monitoring across {{ stats.districts }} districts</p>
                </div>
            </div>

            <!-- Floating stats (top-right) -->
            <div class="absolute top-4 right-4 z-[400] flex flex-col gap-2">
                <div class="neon-card rounded-xl px-4 py-3 min-w-[120px]">
                    <div class="text-2xl font-black text-neon-red" style="text-shadow:0 0 10px rgba(239,68,68,0.7);">{{ stats.broken }}</div>
                    <div class="text-xs text-gray-400 font-semibold">🔴 Broken</div>
                </div>
                <div class="neon-card rounded-xl px-4 py-3">
                    <div class="text-2xl font-black text-neon-amber" style="text-shadow:0 0 10px rgba(245,158,11,0.7);">{{ stats.under_repair }}</div>
                    <div class="text-xs text-gray-400 font-semibold">🟡 Under Repair</div>
                </div>
                <div class="neon-card rounded-xl px-4 py-3">
                    <div class="text-2xl font-black text-neon-green" style="text-shadow:0 0 10px rgba(34,197,94,0.7);">{{ stats.fixed }}</div>
                    <div class="text-xs text-gray-400 font-semibold">🟢 Fixed</div>
                </div>
            </div>

            <!-- District picker (bottom-left) -->
            <div class="absolute bottom-16 left-4 z-[400]">
                <div class="relative">
                    <button
                        @click="showDistrictMenu = !showDistrictMenu"
                        class="neon-card flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold text-white hover:text-neon-yellow transition-colors backdrop-blur-md"
                    >
                        <span>🗺️</span>
                        <span>{{ selectedDistrictName }}</span>
                        <span class="text-gray-500 text-xs ml-1">▾</span>
                    </button>
                    <div
                        v-if="showDistrictMenu"
                        class="absolute bottom-full mb-2 left-0 z-10 w-52 rounded-xl border border-white/10 bg-night-900/98 backdrop-blur-md shadow-2xl overflow-hidden"
                    >
                        <div class="max-h-64 overflow-y-auto">
                            <button
                                @click="selectDistrict(null)"
                                :class="['w-full px-4 py-2.5 text-left text-sm font-semibold transition-colors', !selectedDistrict ? 'text-neon-yellow bg-neon-yellow/10' : 'text-gray-300 hover:bg-white/5']"
                            >
                                🌐 All Districts
                            </button>
                            <button
                                v-for="d in districts"
                                :key="d.id"
                                @click="selectDistrict(d.id)"
                                :class="['w-full px-4 py-2.5 text-left text-sm font-semibold transition-colors', selectedDistrict === d.id ? 'text-neon-yellow bg-neon-yellow/10' : 'text-gray-300 hover:bg-white/5']"
                            >
                                {{ d.name }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status filter bar (bottom-center) -->
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-[400]">
                <div class="neon-card rounded-full px-4 py-2.5 flex items-center gap-2 backdrop-blur-md">
                    <span class="text-xs text-gray-400 font-semibold mr-1">Filter:</span>
                    <button
                        v-for="f in [
                            { id: 'all',   label: 'All',       dot: 'bg-gray-400' },
                            { id: 'red',   label: 'Broken',    dot: 'bg-red-500' },
                            { id: 'amber', label: 'In Repair', dot: 'bg-amber-400' },
                            { id: 'green', label: 'Fixed',     dot: 'bg-green-500' },
                        ]"
                        :key="f.id"
                        @click="filterColor = f.id as typeof filterColor"
                        :class="[
                            'flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold transition-all',
                            filterColor === f.id
                                ? 'bg-neon-yellow text-night-900'
                                : 'text-gray-300 hover:text-white hover:bg-white/10'
                        ]"
                    >
                        <span :class="['h-2 w-2 rounded-full', f.dot]" />
                        {{ f.label }}
                    </button>
                </div>
            </div>

            <!-- CTA button (bottom-right) -->
            <div class="absolute bottom-4 right-4 z-[400]">
                <Link
                    :href="reportCreate.url()"
                    class="flex items-center gap-2 rounded-xl px-5 py-3 font-black text-sm text-night-900 bg-neon-yellow hover:bg-yellow-300 transition-all"
                    style="box-shadow:0 0 20px rgba(250,204,21,0.5);"
                >
                    <span class="text-lg">+</span> Report a Light
                </Link>
            </div>
        </section>

        <!-- ── STATS STRIP ──────────────────────────────────────────────── -->
        <section class="border-y border-neon-yellow/15 bg-night-900 py-5">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                    <div class="text-center">
                        <div class="font-black text-3xl text-white">{{ stats.total.toLocaleString() }}</div>
                        <div class="mt-0.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Total Reports</div>
                    </div>
                    <div class="text-center">
                        <div class="font-black text-3xl text-neon-red" style="text-shadow:0 0 8px rgba(239,68,68,0.5);">{{ stats.broken }}</div>
                        <div class="mt-0.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Broken</div>
                    </div>
                    <div class="text-center">
                        <div class="font-black text-3xl text-neon-amber" style="text-shadow:0 0 8px rgba(245,158,11,0.5);">{{ stats.under_repair }}</div>
                        <div class="mt-0.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Under Repair</div>
                    </div>
                    <div class="text-center">
                        <div class="font-black text-3xl text-neon-green" style="text-shadow:0 0 8px rgba(34,197,94,0.5);">{{ stats.fixed }}</div>
                        <div class="mt-0.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Fixed ✓</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── HOW IT WORKS ─────────────────────────────────────────────── -->
        <section class="py-16 bg-night-950">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-10 text-center">
                    <div class="inline-block rounded-full border border-neon-yellow/30 bg-neon-yellow/10 px-4 py-1 text-xs font-black uppercase tracking-widest text-neon-yellow mb-3">How It Works</div>
                    <h2 class="font-black text-3xl text-white">Three steps to light Kerala</h2>
                </div>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div class="neon-card rounded-2xl p-6 text-center">
                        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-neon-red/20 border border-neon-red/40 text-3xl" style="box-shadow:0 0 16px rgba(239,68,68,0.2);">📍</div>
                        <h3 class="font-black text-white mb-2">Spot & Report</h3>
                        <p class="text-gray-500 text-sm">See a broken street light? Drop a pin on the map and report it in seconds.</p>
                    </div>
                    <div class="neon-card rounded-2xl p-6 text-center">
                        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-neon-amber/20 border border-neon-amber/40 text-3xl" style="box-shadow:0 0 16px rgba(245,158,11,0.2);">✅</div>
                        <h3 class="font-black text-white mb-2">Community Verifies</h3>
                        <p class="text-gray-500 text-sm">Neighbours verify reports. More verifications = faster official attention.</p>
                    </div>
                    <div class="neon-card rounded-2xl p-6 text-center">
                        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-neon-green/20 border border-neon-green/40 text-3xl" style="box-shadow:0 0 16px rgba(34,197,94,0.2);">⚡</div>
                        <h3 class="font-black text-white mb-2">Officials Repair</h3>
                        <p class="text-gray-500 text-sm">Officials track assignments, update repair status, and close the loop.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── RECENT REPORTS ───────────────────────────────────────────── -->
        <section class="py-16 bg-night-900">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-8 flex items-center justify-between">
                    <div>
                        <div class="inline-block rounded-full border border-neon-yellow/25 bg-neon-yellow/8 px-3 py-0.5 text-xs font-black uppercase tracking-widest text-neon-yellow mb-2">Latest</div>
                        <h2 class="font-black text-2xl text-white">Recent Reports</h2>
                    </div>
                    <Link :href="reportsIndex.url()" class="text-sm font-semibold text-neon-yellow hover:text-yellow-300 transition-colors">
                        View all →
                    </Link>
                </div>

                <div v-if="recentReports.length" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <Link
                        v-for="r in recentReports"
                        :key="r.id"
                        :href="`/complaints/${r.id}`"
                        class="neon-card rounded-xl p-4 block"
                    >
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 text-2xl">{{ r.category?.icon ?? '💡' }}</div>
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-white text-sm leading-tight truncate">{{ r.title }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ r.district?.name }} · {{ timeAgo(r.created_at) }}</p>
                            </div>
                            <div :class="['h-2.5 w-2.5 rounded-full flex-shrink-0 mt-1', statusDotColor[r.status] ?? 'bg-gray-500']" />
                        </div>
                        <div class="mt-3 flex items-center gap-2 text-xs text-gray-500">
                            <span class="px-2 py-0.5 rounded-full bg-white/5 border border-white/10">{{ statusLabel(r.status) }}</span>
                            <span v-if="r.verified_count" class="flex items-center gap-1">✅ {{ r.verified_count }}</span>
                        </div>
                    </Link>
                </div>
                <div v-else class="py-16 text-center">
                    <div class="text-5xl mb-4">💡</div>
                    <p class="text-gray-500 font-semibold">No reports yet.</p>
                    <Link :href="reportCreate.url()" class="mt-4 inline-block rounded-xl bg-neon-yellow px-6 py-3 font-bold text-night-900 text-sm hover:bg-yellow-300 transition-colors">
                        Be the first to report
                    </Link>
                </div>
            </div>
        </section>

        <!-- ── MOST VERIFIED ────────────────────────────────────────────── -->
        <section v-if="topReports.length" class="py-16 bg-night-950">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-8">
                    <div class="inline-block rounded-full border border-neon-red/30 bg-neon-red/10 px-3 py-0.5 text-xs font-black uppercase tracking-widest text-neon-red mb-2">Urgent</div>
                    <h2 class="font-black text-2xl text-white">Most Verified Broken Lights</h2>
                    <p class="text-sm text-gray-500 mt-1">Verified by the community — needs immediate attention</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <Link
                        v-for="(r, i) in topReports"
                        :key="r.id"
                        :href="`/complaints/${r.id}`"
                        class="neon-card rounded-xl p-4 block group"
                        style="border-color:rgba(239,68,68,0.15);"
                    >
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 flex h-8 w-8 items-center justify-center rounded-full bg-neon-red/20 border border-neon-red/30 text-sm font-black text-neon-red">
                                {{ i + 1 }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-white text-sm leading-tight truncate">{{ r.title }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ r.district?.name }}</p>
                            </div>
                            <span class="text-xl flex-shrink-0">{{ r.category?.icon ?? '💡' }}</span>
                        </div>
                        <div class="mt-3 flex items-center gap-3 text-xs text-gray-400">
                            <span class="flex items-center gap-1 text-neon-yellow font-bold">
                                ✅ {{ r.verified_count ?? 0 }} verified
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-white/5 border border-white/10">{{ statusLabel(r.status) }}</span>
                        </div>
                    </Link>
                </div>
            </div>
        </section>

        <!-- ── CTA ─────────────────────────────────────────────────────── -->
        <section class="border-t border-neon-yellow/10 bg-night-900 py-16">
            <div class="mx-auto max-w-2xl px-4 text-center">
                <div class="text-5xl mb-4">💡</div>
                <h2 class="font-black text-4xl text-white leading-tight mb-4">
                    See a broken light?<br />
                    <span class="text-neon-yellow">Report it now.</span>
                </h2>
                <p class="text-gray-400 mb-8">Every report matters. Together we can light every street in Kerala.</p>
                <Link
                    :href="reportCreate.url()"
                    class="inline-flex items-center gap-2 rounded-xl px-8 py-4 font-black text-lg text-night-900 bg-neon-yellow hover:bg-yellow-300 transition-all"
                    style="box-shadow:0 0 30px rgba(250,204,21,0.4);"
                >
                    📍 Drop a Pin on the Map
                </Link>
            </div>
        </section>

    </AppLayout>
</template>
