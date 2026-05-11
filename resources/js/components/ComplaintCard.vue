<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { Complaint } from '@/types/auth';
import StatusBadge from '@/components/StatusBadge.vue';
import { show } from '@/routes/complaints/index';

defineProps<{ complaint: Complaint }>();

function timeAgo(date: string): string {
    const diff = Date.now() - new Date(date).getTime();
    const days = Math.floor(diff / 86400000);
    if (days === 0) { return 'Today'; }
    if (days === 1) { return 'Yesterday'; }
    if (days < 30) { return `${days}d ago`; }
    if (days < 365) { return `${Math.floor(days / 30)}mo ago`; }
    return `${Math.floor(days / 365)}y ago`;
}

const markerDot: Record<string, string> = {
    pending: 'bg-red-500',
    acknowledged: 'bg-amber-400',
    in_progress: 'bg-purple-500',
    resolved: 'bg-green-500',
    rejected: 'bg-gray-500',
};
</script>

<template>
    <Link :href="show.url(complaint.id)" class="block group">
        <article class="neon-card h-full rounded-2xl p-5 flex flex-col gap-3">
            <!-- Category + Status -->
            <div class="flex items-center justify-between flex-wrap gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/8 border border-white/10 px-2.5 py-0.5 text-xs font-bold text-gray-300">
                    {{ complaint.category?.icon }} {{ complaint.category?.name }}
                </span>
                <StatusBadge :status="complaint.status" />
            </div>

            <!-- Photo -->
            <div v-if="complaint.photo" class="overflow-hidden rounded-xl border border-white/10">
                <img :src="`/storage/${complaint.photo}`" :alt="complaint.title" class="h-36 w-full object-cover" />
            </div>

            <!-- Title -->
            <h3 class="font-black text-base leading-tight text-white line-clamp-2 group-hover:text-neon-yellow transition-colors">
                {{ complaint.title }}
            </h3>

            <!-- Description -->
            <p class="text-xs text-gray-500 line-clamp-2 flex-1">{{ complaint.description }}</p>

            <!-- Meta -->
            <div class="flex items-center justify-between text-xs text-gray-600 mt-auto pt-3 border-t border-white/8">
                <div class="flex items-center gap-3">
                    <span class="flex items-center gap-1">
                        <span :class="['h-2 w-2 rounded-full', markerDot[complaint.status] ?? 'bg-gray-500']" />
                    </span>
                    <span v-if="complaint.verified_count" class="flex items-center gap-0.5 text-neon-yellow/70">
                        ✅ <span class="font-bold">{{ complaint.verified_count }}</span>
                    </span>
                    <span class="flex items-center gap-0.5">
                        📍 {{ complaint.district?.name }}
                    </span>
                </div>
                <span class="text-gray-600">{{ timeAgo(complaint.created_at) }}</span>
            </div>

            <!-- User -->
            <div v-if="complaint.user?.name" class="flex items-center gap-2 text-xs text-gray-600">
                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-night-700 border border-neon-yellow/20 text-xs font-bold text-neon-yellow/70">
                    {{ complaint.user.name[0]?.toUpperCase() }}
                </span>
                <span>{{ complaint.user.name }}</span>
            </div>
        </article>
    </Link>
</template>
