<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import ComplaintCard from '@/components/ComplaintCard.vue';
import Pagination from '@/components/Pagination.vue';
import type { Category, Complaint, District, PaginatedData } from '@/types/auth';
import { index as reportsIndex, create as reportCreate } from '@/routes/complaints/index';

const props = defineProps<{
    complaints: PaginatedData<Complaint>;
    districts: District[];
    categories: Category[];
    filters: { district_id?: string; category_id?: string; status?: string; search?: string };
}>();

const search = ref(props.filters.search ?? '');
const districtId = ref(props.filters.district_id ?? '');
const categoryId = ref(props.filters.category_id ?? '');
const status = ref(props.filters.status ?? '');

let searchTimer: ReturnType<typeof setTimeout>;

function applyFilters() {
    router.get(
        reportsIndex.url(),
        { search: search.value, district_id: districtId.value, category_id: categoryId.value, status: status.value },
        { preserveState: true, replace: true },
    );
}

watch([districtId, categoryId, status], applyFilters);
watch(search, () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(applyFilters, 400);
});

const statuses = [
    { value: '',             label: 'All Status' },
    { value: 'pending',      label: '🔴 Reported' },
    { value: 'acknowledged', label: '🟡 Verified' },
    { value: 'in_progress',  label: '🔧 Under Repair' },
    { value: 'resolved',     label: '🟢 Fixed' },
    { value: 'rejected',     label: '⚫ Invalid' },
];
</script>

<template>
    <Head title="Street Light Reports — VelichamKerala" />
    <AppLayout>
        <!-- Page header -->
        <div class="border-b border-neon-yellow/15 bg-night-900 py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h1 class="font-black text-2xl text-white">📋 Street Light Reports</h1>
                        <p class="mt-0.5 text-sm text-gray-500">{{ complaints.total }} reports from across Kerala</p>
                    </div>
                    <Link
                        :href="reportCreate.url()"
                        class="rounded-xl bg-neon-yellow px-5 py-2.5 font-bold text-night-900 text-sm hover:bg-yellow-300 transition-colors"
                        style="box-shadow:0 0 12px rgba(250,204,21,0.3);"
                    >
                        + Report a Light
                    </Link>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="mb-6 neon-card rounded-2xl p-4">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="lg:col-span-1">
                        <input
                            v-model="search"
                            type="search"
                            placeholder="🔍 Search reports..."
                            class="w-full rounded-xl border border-white/15 bg-night-800 px-4 py-2.5 text-sm font-medium text-white placeholder-gray-600 focus:border-neon-yellow/40 focus:outline-none"
                        />
                    </div>
                    <select
                        v-model="districtId"
                        class="rounded-xl border border-white/15 bg-night-800 px-4 py-2.5 text-sm font-medium text-white focus:border-neon-yellow/40 focus:outline-none"
                    >
                        <option value="" class="bg-night-800">All Districts</option>
                        <option v-for="d in districts" :key="d.id" :value="String(d.id)" class="bg-night-800">{{ d.name }}</option>
                    </select>
                    <select
                        v-model="categoryId"
                        class="rounded-xl border border-white/15 bg-night-800 px-4 py-2.5 text-sm font-medium text-white focus:border-neon-yellow/40 focus:outline-none"
                    >
                        <option value="" class="bg-night-800">All Issue Types</option>
                        <option v-for="c in categories" :key="c.id" :value="String(c.id)" class="bg-night-800">{{ c.icon }} {{ c.name }}</option>
                    </select>
                    <select
                        v-model="status"
                        class="rounded-xl border border-white/15 bg-night-800 px-4 py-2.5 text-sm font-medium text-white focus:border-neon-yellow/40 focus:outline-none"
                    >
                        <option v-for="s in statuses" :key="s.value" :value="s.value" class="bg-night-800">{{ s.label }}</option>
                    </select>
                </div>
            </div>

            <!-- Grid -->
            <div v-if="complaints.data.length" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <ComplaintCard v-for="c in complaints.data" :key="c.id" :complaint="c" />
            </div>

            <!-- Empty state -->
            <div v-else class="py-24 text-center">
                <div class="text-7xl mb-5">💡</div>
                <h3 class="font-black text-2xl text-white">No reports found</h3>
                <p class="mt-2 text-gray-500 text-sm">Try adjusting your filters or report a broken light.</p>
                <Link
                    :href="reportCreate.url()"
                    class="mt-6 inline-block rounded-xl bg-neon-yellow px-6 py-3 font-bold text-night-900 text-sm hover:bg-yellow-300 transition-colors"
                >
                    Report a Street Light
                </Link>
            </div>

            <Pagination :data="(complaints as any)" />
        </div>
    </AppLayout>
</template>
