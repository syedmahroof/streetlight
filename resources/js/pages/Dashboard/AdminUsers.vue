<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import Pagination from '@/components/Pagination.vue';
import type { PaginatedData, User } from '@/types/auth';
import { dashboard, users as usersPage } from '@/routes/admin/index';

const props = defineProps<{
    users: PaginatedData<User>;
    filters: { role?: string; search?: string };
}>();

const roleFilter = ref(props.filters.role ?? '');
const search = ref(props.filters.search ?? '');
let searchTimer: ReturnType<typeof setTimeout>;

function applyFilters() {
    router.get(usersPage.url(), { role: roleFilter.value, search: search.value }, { preserveState: true });
}

watch(roleFilter, applyFilters);
watch(search, () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(applyFilters, 400);
});

const roleBadge: Record<string, string> = {
    citizen:        'bg-neon-blue/15 text-neon-blue border-neon-blue/25',
    representative: 'bg-neon-yellow/15 text-neon-yellow border-neon-yellow/25',
    admin:          'bg-neon-red/15 text-neon-red border-neon-red/25',
};

const roleLabel: Record<string, string> = {
    citizen: 'Citizen',
    representative: 'Officer',
    admin: 'Admin',
};
</script>

<template>
    <Head title="Admin — Manage Users" />
    <AppLayout>
        <div class="border-b border-neon-yellow/15 bg-night-900 py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex items-center gap-4">
                <Link :href="dashboard.url()" class="text-sm font-semibold text-gray-500 hover:text-neon-yellow transition-colors">← Dashboard</Link>
                <h1 class="font-black text-xl text-white">Manage Users</h1>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <div class="mb-5 flex flex-wrap gap-3">
                <input
                    v-model="search"
                    type="search"
                    placeholder="🔍 Search users..."
                    class="rounded-xl border border-white/15 bg-night-800 px-4 py-2 text-sm font-medium text-white placeholder-gray-600 focus:outline-none focus:border-neon-yellow/40"
                />
                <select
                    v-model="roleFilter"
                    class="rounded-xl border border-white/15 bg-night-800 px-3 py-2 text-sm font-medium text-white focus:outline-none"
                >
                    <option value="" class="bg-night-800">All Roles</option>
                    <option value="citizen" class="bg-night-800">Citizen</option>
                    <option value="representative" class="bg-night-800">Officer</option>
                    <option value="admin" class="bg-night-800">Admin</option>
                </select>
                <span class="self-center text-xs text-gray-500">{{ users.total }} users</span>
            </div>

            <div class="neon-card rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-white/8 bg-night-800/50">
                            <tr>
                                <th class="px-4 py-3 text-left font-black text-xs text-gray-500 uppercase tracking-wide">Name</th>
                                <th class="px-4 py-3 text-left font-black text-xs text-gray-500 uppercase tracking-wide">Contact</th>
                                <th class="px-4 py-3 text-left font-black text-xs text-gray-500 uppercase tracking-wide">Role</th>
                                <th class="px-4 py-3 text-left font-black text-xs text-gray-500 uppercase tracking-wide">District</th>
                                <th class="px-4 py-3 text-left font-black text-xs text-gray-500 uppercase tracking-wide">Joined</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            <tr v-for="u in users.data" :key="u.id" class="hover:bg-white/3 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-night-700 border border-neon-yellow/20 text-xs font-black text-neon-yellow/70">
                                            {{ u.name[0].toUpperCase() }}
                                        </span>
                                        <span class="font-bold text-white">{{ u.name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500">{{ u.email ?? u.phone ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    <span
                                        class="rounded-full border px-2.5 py-0.5 text-xs font-bold"
                                        :class="roleBadge[u.role] ?? 'bg-white/8 text-gray-400 border-white/10'"
                                    >
                                        {{ roleLabel[u.role] ?? u.role }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-600">{{ (u as any).district?.name ?? '—' }}</td>
                                <td class="px-4 py-3 text-xs text-gray-600">{{ new Date(u.created_at).toLocaleDateString() }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-if="!users.data.length" class="py-12 text-center text-sm text-gray-600">
                    No users found.
                </div>
            </div>
            <Pagination :data="(users as any)" />
        </div>
    </AppLayout>
</template>
