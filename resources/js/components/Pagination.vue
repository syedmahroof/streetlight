<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { PaginatedData } from '@/types/auth';

defineProps<{ data: PaginatedData<unknown> }>();
</script>

<template>
    <div v-if="data.last_page > 1" class="flex flex-wrap items-center justify-center gap-2 py-6">
        <template v-for="link in data.links" :key="link.label">
            <Link
                v-if="link.url"
                :href="link.url"
                class="rounded-lg border px-3 py-1.5 text-sm font-bold transition-colors"
                :class="link.active
                    ? 'bg-neon-yellow text-night-900 border-neon-yellow'
                    : 'bg-night-800 border-white/15 text-gray-400 hover:text-white hover:border-white/25'"
                v-html="link.label"
            />
            <span
                v-else
                class="rounded-lg border border-white/8 px-3 py-1.5 text-sm font-bold text-gray-700"
                v-html="link.label"
            />
        </template>
    </div>
</template>
