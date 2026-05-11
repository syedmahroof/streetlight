<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import Pagination from '@/components/Pagination.vue';
import type { Complaint, District, PaginatedData } from '@/types/auth';
import { dashboard, complaints as complaintsPage } from '@/routes/admin/index';
import { status as adminStatusRoute } from '@/routes/admin/complaints/index';
import { show as complaintShow } from '@/routes/complaints/index';

const props = defineProps<{
    complaints: PaginatedData<Complaint>;
    districts: District[];
    filters: { status?: string; district_id?: string };
}>();

const statusFilter = ref(props.filters.status ?? '');
const districtFilter = ref(props.filters.district_id ?? '');

function applyFilters() {
    router.get(complaintsPage.url(), { status: statusFilter.value, district_id: districtFilter.value }, { preserveState: true });
}

watch([statusFilter, districtFilter], applyFilters);

function updateStatus(complaint: Complaint, newStatus: string) {
    router.patch(adminStatusRoute.url(complaint.id), { status: newStatus }, { preserveState: true });
}

function timeAgo(date: string): string {
    const diff = Date.now() - new Date(date).getTime();
    const days = Math.floor(diff / 86400000);
    if (days === 0) { return 'Today'; }
    if (days === 1) { return 'Yesterday'; }
    if (days < 30) { return `${days}d ago`; }
    return `${Math.floor(days / 30)}mo ago`;
}

const statusOptions = [
    { value: 'pending',      label: '🔴 Reported' },
    { value: 'acknowledged', label: '🟡 Verified' },
    { value: 'in_progress',  label: '🔧 Under Repair' },
    { value: 'resolved',     label: '🟢 Fixed' },
    { value: 'rejected',     label: '⚫ Invalid' },
];
</script>

<template>
    <Head title="Admin — Manage Reports" />
    <AppLayout>
        <div class="border-b border-neon-yellow/15 bg-night-900 py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex items-center gap-4">
                <Link :href="dashboard.url()" class="text-sm font-semibold text-gray-500 hover:text-neon-yellow transition-colors">← Dashboard</Link>
                <h1 class="font-black text-xl text-white">Manage Street Light Reports</h1>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <div class="mb-5 flex flex-wrap gap-3">
                <select
                    v-model="statusFilter"
                    class="rounded-xl border border-white/15 bg-night-800 px-3 py-2 text-sm font-medium text-white focus:outline-none"
                >
                    <option value="" class="bg-night-800">All Statuses</option>
                    <option v-for="s in statusOptions" :key="s.value" :value="s.value" class="bg-night-800">{{ s.label }}</option>
                </select>
                <select
                    v-model="districtFilter"
                    class="rounded-xl border border-white/15 bg-night-800 px-3 py-2 text-sm font-medium text-white focus:outline-none"
                >
                    <option value="" class="bg-night-800">All Districts</option>
                    <option v-for="d in districts" :key="d.id" :value="String(d.id)" class="bg-night-800">{{ d.name }}</option>
                </select>
                <span class="self-center text-xs text-gray-500">{{ complaints.total }} reports</span>
            </div>

            <div class="neon-card rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-white/8 bg-night-800/50">
                            <tr>
                                <th class="px-4 py-3 text-left font-black text-xs text-gray-500 uppercase tracking-wide">Report</th>
                                <th class="px-4 py-3 text-left font-black text-xs text-gray-500 uppercase tracking-wide">District</th>
                                <th class="px-4 py-3 text-left font-black text-xs text-gray-500 uppercase tracking-wide">Officer</th>
                                <th class="px-4 py-3 text-left font-black text-xs text-gray-500 uppercase tracking-wide">Status</th>
                                <th class="px-4 py-3 text-left font-black text-xs text-gray-500 uppercase tracking-wide">Date</th>
                                <th class="px-4 py-3 text-left font-black text-xs text-gray-500 uppercase tracking-wide">Update</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            <tr v-for="c in complaints.data" :key="c.id" class="hover:bg-white/3 transition-colors">
                                <td class="px-4 py-3">
                                    <Link :href="complaintShow.url(c.id)" class="font-bold text-white hover:text-neon-yellow block max-w-xs truncate transition-colors">
                                        {{ c.category?.icon }} {{ c.title }}
                                    </Link>
                                    <span class="text-xs text-gray-600">by {{ c.user?.name }}</span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-400">{{ c.district?.name }}</td>
                                <td class="px-4 py-3 text-xs text-gray-600">{{ c.representative?.user?.name ?? '—' }}</td>
                                <td class="px-4 py-3"><StatusBadge :status="c.status" /></td>
                                <td class="px-4 py-3 text-xs text-gray-600">{{ timeAgo(c.created_at) }}</td>
                                <td class="px-4 py-3">
                                    <select
                                        :value="c.status"
                                        class="rounded-lg border border-white/15 bg-night-800 px-2 py-1 text-xs font-bold text-white focus:outline-none"
                                        @change="updateStatus(c, ($event.target as HTMLSelectElement).value)"
                                    >
                                        <option v-for="s in statusOptions" :key="s.value" :value="s.value" class="bg-night-800">{{ s.label }}</option>
                                    </select>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-if="!complaints.data.length" class="py-12 text-center text-sm text-gray-600">
                    No reports found.
                </div>
            </div>
            <Pagination :data="(complaints as any)" />
        </div>
    </AppLayout>
</template>
