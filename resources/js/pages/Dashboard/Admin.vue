<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import type { Category, Complaint, District } from '@/types/auth';
import { dashboard, complaints as complaintsPage, users as usersPage } from '@/routes/admin/index';
import { show as complaintShow } from '@/routes/complaints/index';

defineProps<{
    stats: {
        total_users: number;
        total_complaints: number;
        pending_complaints: number;
        resolved_complaints: number;
        total_representatives: number;
    };
    recentComplaints: Complaint[];
    categories: Category[];
    districts: District[];
}>();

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
    <Head title="Admin Dashboard — VelichamKerala" />
    <AppLayout>
        <div class="border-b border-neon-yellow/15 bg-night-900 py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h1 class="font-black text-2xl text-white">⚡ Admin Dashboard</h1>
                <p class="mt-0.5 text-sm text-gray-500">VelichamKerala platform overview</p>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 space-y-6">
            <!-- Stats -->
            <div class="grid grid-cols-2 gap-4 md:grid-cols-5">
                <div class="neon-card rounded-2xl p-4 text-center">
                    <div class="font-black text-3xl text-white">{{ stats.total_users }}</div>
                    <div class="mt-1 text-xs font-semibold text-gray-500 uppercase tracking-wide">👥 Users</div>
                </div>
                <div class="neon-card rounded-2xl p-4 text-center">
                    <div class="font-black text-3xl text-white">{{ stats.total_complaints }}</div>
                    <div class="mt-1 text-xs font-semibold text-gray-500 uppercase tracking-wide">💡 Reports</div>
                </div>
                <div class="neon-card rounded-2xl p-4 text-center" style="border-color:rgba(239,68,68,0.2);">
                    <div class="font-black text-3xl text-neon-red" style="text-shadow:0 0 8px rgba(239,68,68,0.4);">{{ stats.pending_complaints }}</div>
                    <div class="mt-1 text-xs font-semibold text-gray-500 uppercase tracking-wide">🔴 Reported</div>
                </div>
                <div class="neon-card rounded-2xl p-4 text-center" style="border-color:rgba(34,197,94,0.2);">
                    <div class="font-black text-3xl text-neon-green" style="text-shadow:0 0 8px rgba(34,197,94,0.4);">{{ stats.resolved_complaints }}</div>
                    <div class="mt-1 text-xs font-semibold text-gray-500 uppercase tracking-wide">🟢 Fixed</div>
                </div>
                <div class="neon-card rounded-2xl p-4 text-center" style="border-color:rgba(56,189,248,0.2);">
                    <div class="font-black text-3xl text-neon-blue">{{ stats.total_representatives }}</div>
                    <div class="mt-1 text-xs font-semibold text-gray-500 uppercase tracking-wide">🏛️ Officers</div>
                </div>
            </div>

            <!-- Quick links -->
            <div class="flex flex-wrap gap-3">
                <Link
                    :href="complaintsPage.url()"
                    class="rounded-xl bg-neon-yellow px-5 py-2.5 font-bold text-night-900 text-sm hover:bg-yellow-300 transition-colors"
                >
                    📋 Manage Reports
                </Link>
                <Link
                    :href="usersPage.url()"
                    class="rounded-xl bg-night-700 border border-white/15 px-5 py-2.5 font-bold text-white text-sm hover:border-neon-yellow/30 transition-colors"
                >
                    👥 Manage Users
                </Link>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Recent reports -->
                <div class="lg:col-span-2">
                    <div class="neon-card rounded-2xl overflow-hidden">
                        <div class="border-b border-white/8 px-5 py-3">
                            <h2 class="font-black text-sm text-white uppercase tracking-wide">Recent Reports</h2>
                        </div>
                        <div class="divide-y divide-white/5">
                            <div v-for="c in recentComplaints" :key="c.id" class="flex items-center gap-3 px-5 py-3">
                                <span class="text-xl flex-shrink-0">{{ c.category?.icon }}</span>
                                <div class="flex-1 min-w-0">
                                    <Link :href="complaintShow.url(c.id)" class="font-bold text-sm text-white hover:text-neon-yellow truncate block transition-colors">
                                        {{ c.title }}
                                    </Link>
                                    <div class="text-xs text-gray-600">{{ c.district?.name }} · {{ c.user?.name }} · {{ timeAgo(c.created_at) }}</div>
                                </div>
                                <StatusBadge :status="c.status" />
                            </div>
                        </div>
                        <div v-if="!recentComplaints.length" class="py-10 text-center text-sm text-gray-600">No reports yet.</div>
                    </div>
                </div>

                <!-- Issue type breakdown -->
                <div>
                    <div class="neon-card rounded-2xl overflow-hidden">
                        <div class="border-b border-white/8 px-5 py-3">
                            <h2 class="font-black text-sm text-white uppercase tracking-wide">By Issue Type</h2>
                        </div>
                        <div class="divide-y divide-white/5 p-2">
                            <div v-for="cat in categories" :key="cat.id" class="flex items-center gap-3 px-3 py-2.5">
                                <span class="text-lg">{{ cat.icon }}</span>
                                <span class="flex-1 text-xs font-medium text-gray-400">{{ cat.name }}</span>
                                <span class="font-black text-sm text-neon-yellow">{{ cat.complaints_count ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
