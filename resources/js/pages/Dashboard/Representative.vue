<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import Pagination from '@/components/Pagination.vue';
import type { Complaint, PaginatedData, Representative } from '@/types/auth';
import { dashboard } from '@/routes/representative/index';
import { status as statusRoute, reply as replyRoute } from '@/routes/representative/complaints/index';

const props = defineProps<{
    representative: Representative;
    complaints: PaginatedData<Complaint>;
    stats: { total: number; pending: number; in_progress: number; resolved: number };
    filters: { status?: string };
}>();

const statusFilter = ref(props.filters.status ?? '');
const activeComplaint = ref<Complaint | null>(null);
const replyText = ref('');
const newStatus = ref('');
const updating = ref(false);

function filterByStatus() {
    router.get(dashboard.url(), { status: statusFilter.value }, { preserveState: true });
}

function openComplaint(c: Complaint) {
    activeComplaint.value = c;
    newStatus.value = c.status;
    replyText.value = '';
}

function closeModal() {
    activeComplaint.value = null;
}

function updateStatus() {
    if (!activeComplaint.value) { return; }
    updating.value = true;
    router.patch(
        statusRoute.url(activeComplaint.value.id),
        { status: newStatus.value },
        { onFinish: () => { updating.value = false; closeModal(); } },
    );
}

const replyForm = useForm({ content: '' });

function submitReply() {
    if (!activeComplaint.value) { return; }
    replyForm.content = replyText.value;
    replyForm.post(replyRoute.url(activeComplaint.value.id), {
        onSuccess: () => { replyText.value = ''; closeModal(); },
    });
}

const statusOptions = [
    { value: 'pending',      label: '🔴 Reported' },
    { value: 'acknowledged', label: '🟡 Verified' },
    { value: 'in_progress',  label: '🔧 Under Repair' },
    { value: 'resolved',     label: '🟢 Fixed' },
    { value: 'rejected',     label: '⚫ Invalid' },
];

function timeAgo(date: string): string {
    const diff = Date.now() - new Date(date).getTime();
    const days = Math.floor(diff / 86400000);
    if (days === 0) { return 'Today'; }
    if (days === 1) { return 'Yesterday'; }
    if (days < 30) { return `${days}d ago`; }
    return `${Math.floor(days / 30)}mo ago`;
}
</script>

<template>
    <Head title="Officer Dashboard — VelichamKerala" />
    <AppLayout>
        <!-- Header -->
        <div class="border-b border-neon-yellow/15 bg-night-900 py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Maintenance Officer Dashboard</p>
                        <h1 class="font-black text-2xl text-white">{{ representative.user?.name }}</h1>
                        <p class="text-gray-500 text-sm mt-0.5">
                            {{ representative.constituency?.type?.toUpperCase() }} · {{ representative.constituency?.name }}
                        </p>
                    </div>
                    <div class="rounded-xl bg-neon-yellow/10 border border-neon-yellow/20 px-4 py-2 text-center">
                        <div class="font-black text-2xl text-neon-yellow">{{ representative.resolution_rate ?? 0 }}%</div>
                        <div class="text-xs text-gray-500">Fix Rate</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <!-- Stats -->
            <div class="mb-6 grid grid-cols-2 gap-4 md:grid-cols-4">
                <div class="neon-card rounded-2xl p-4 text-center">
                    <div class="font-black text-3xl text-white">{{ stats.total }}</div>
                    <div class="mt-0.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Total</div>
                </div>
                <div class="neon-card rounded-2xl p-4 text-center" style="border-color:rgba(239,68,68,0.2);">
                    <div class="font-black text-3xl text-neon-red">{{ stats.pending }}</div>
                    <div class="mt-0.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">🔴 Reported</div>
                </div>
                <div class="neon-card rounded-2xl p-4 text-center" style="border-color:rgba(139,92,246,0.2);">
                    <div class="font-black text-3xl text-purple-400">{{ stats.in_progress }}</div>
                    <div class="mt-0.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">🔧 Repairing</div>
                </div>
                <div class="neon-card rounded-2xl p-4 text-center" style="border-color:rgba(34,197,94,0.2);">
                    <div class="font-black text-3xl text-neon-green">{{ stats.resolved }}</div>
                    <div class="mt-0.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">🟢 Fixed</div>
                </div>
            </div>

            <!-- Filter buttons -->
            <div class="mb-5 flex flex-wrap items-center gap-2">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wide">Filter:</span>
                <button
                    class="rounded-full px-3 py-1 text-xs font-bold transition-colors border"
                    :class="statusFilter === '' ? 'bg-neon-yellow text-night-900 border-neon-yellow' : 'bg-night-800 text-gray-400 border-white/15 hover:text-white'"
                    @click="statusFilter = ''; filterByStatus()"
                >All</button>
                <button
                    v-for="s in statusOptions"
                    :key="s.value"
                    class="rounded-full px-3 py-1 text-xs font-bold transition-colors border"
                    :class="statusFilter === s.value ? 'bg-neon-yellow text-night-900 border-neon-yellow' : 'bg-night-800 text-gray-400 border-white/15 hover:text-white'"
                    @click="statusFilter = s.value; filterByStatus()"
                >{{ s.label }}</button>
            </div>

            <!-- Reports list -->
            <div class="neon-card rounded-2xl overflow-hidden">
                <div v-if="complaints.data.length" class="divide-y divide-white/5">
                    <div
                        v-for="c in complaints.data"
                        :key="c.id"
                        class="flex flex-wrap items-center gap-4 p-4 hover:bg-white/3 transition-colors cursor-pointer"
                        @click="openComplaint(c)"
                    >
                        <div class="flex-1 min-w-0">
                            <div class="font-bold text-sm text-white truncate">
                                {{ c.category?.icon }} {{ c.title }}
                            </div>
                            <div class="flex flex-wrap items-center gap-3 mt-1 text-xs text-gray-600">
                                <span>📍 {{ c.district?.name }}</span>
                                <span v-if="c.location">🏠 {{ c.location }}</span>
                                <span v-if="c.pole_number">🪧 Pole {{ c.pole_number }}</span>
                                <span>{{ timeAgo(c.created_at) }}</span>
                                <span v-if="c.verified_count" class="text-neon-yellow/70">✅ {{ c.verified_count }} verified</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <StatusBadge :status="c.status" />
                            <span class="text-gray-600 text-sm">→</span>
                        </div>
                    </div>
                </div>
                <div v-else class="py-16 text-center text-sm text-gray-600">
                    No street light reports in your area yet.
                </div>
            </div>

            <Pagination :data="(complaints as any)" />
        </div>

        <!-- Report detail modal -->
        <Teleport to="body">
            <div v-if="activeComplaint" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm" @click.self="closeModal">
                <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl bg-night-800 border border-neon-yellow/20 p-6" style="box-shadow:0 0 40px rgba(0,0,0,0.8);">
                    <div class="flex items-start justify-between mb-4">
                        <h2 class="font-black text-lg text-white flex-1 pr-4 leading-tight">{{ activeComplaint.title }}</h2>
                        <button class="rounded-lg border border-white/15 px-2 py-1 text-gray-400 hover:text-neon-yellow text-sm transition-colors" @click="closeModal">✕</button>
                    </div>

                    <div class="mb-4 flex flex-wrap items-center gap-2 text-xs text-gray-500">
                        <span>{{ activeComplaint.category?.icon }} {{ activeComplaint.category?.name }}</span>
                        <span>·</span>
                        <span>📍 {{ activeComplaint.district?.name }}</span>
                        <span v-if="activeComplaint.location">· 🏠 {{ activeComplaint.location }}</span>
                        <span v-if="activeComplaint.pole_number">· 🪧 Pole {{ activeComplaint.pole_number }}</span>
                        <StatusBadge :status="activeComplaint.status" />
                    </div>

                    <div v-if="activeComplaint.description" class="text-gray-400 text-sm leading-relaxed mb-5 bg-night-900/50 rounded-xl p-4 border border-white/5">
                        {{ activeComplaint.description }}
                    </div>

                    <div v-if="activeComplaint.verified_count" class="mb-4 text-xs text-neon-yellow/70">
                        ✅ Verified by {{ activeComplaint.verified_count }} community members
                    </div>

                    <!-- Update status -->
                    <div class="mb-5">
                        <label class="mb-2 block font-bold text-xs text-gray-500 uppercase tracking-wide">Update Repair Status</label>
                        <div class="flex flex-wrap gap-2">
                            <button
                                v-for="s in statusOptions"
                                :key="s.value"
                                class="rounded-full border px-3 py-1 text-xs font-bold transition-colors"
                                :class="newStatus === s.value
                                    ? 'bg-neon-yellow text-night-900 border-neon-yellow'
                                    : 'bg-night-700 text-gray-400 border-white/15 hover:text-white'"
                                @click="newStatus = s.value"
                            >{{ s.label }}</button>
                        </div>
                        <button
                            :disabled="newStatus === activeComplaint.status || updating"
                            class="mt-3 rounded-xl bg-neon-yellow px-5 py-2 text-sm font-bold text-night-900 hover:bg-yellow-300 disabled:opacity-40 transition-colors"
                            @click="updateStatus"
                        >
                            {{ updating ? 'Updating...' : 'Save Status' }}
                        </button>
                    </div>

                    <!-- Official reply -->
                    <div>
                        <label class="mb-2 block font-bold text-xs text-gray-500 uppercase tracking-wide">Send Official Update</label>
                        <textarea
                            v-model="replyText"
                            rows="3"
                            class="w-full rounded-xl border border-white/15 bg-night-900 px-4 py-3 text-sm font-medium text-white placeholder-gray-600 focus:border-neon-yellow/40 focus:outline-none resize-none"
                            placeholder="e.g. Repair crew dispatched, expected fix by tomorrow..."
                        />
                        <button
                            :disabled="!replyText.trim() || replyForm.processing"
                            class="mt-3 rounded-xl bg-night-700 border border-neon-yellow/25 px-5 py-2 text-sm font-bold text-neon-yellow hover:bg-night-600 disabled:opacity-40 transition-colors"
                            @click="submitReply"
                        >
                            {{ replyForm.processing ? 'Sending...' : '📡 Send Official Update' }}
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>
    </AppLayout>
</template>
