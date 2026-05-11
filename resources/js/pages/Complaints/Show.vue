<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import ClientOnly from '@/components/ClientOnly.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import StreetLightMap from '@/components/StreetLightMap.vue';
import type { MapMarker } from '@/components/StreetLightMap.vue';
import type { Auth, Complaint } from '@/types/auth';
import { index as reportsIndex, upvote } from '@/routes/complaints/index';
import { store as replyStore } from '@/routes/complaints/replies/index';
import { login } from '@/routes/index';

const props = defineProps<{ complaint: Complaint; hasUpvoted: boolean }>();

const page = usePage<{ auth: Auth }>();
const user = page.props.auth?.user;

const verified = ref(props.hasUpvoted);
const verifiedCount = ref(props.complaint.verified_count ?? 0);
const verifying = ref(false);

async function toggleVerify() {
    if (!user || verifying.value) { return; }
    verifying.value = true;
    try {
        const res = await fetch(upvote.url(props.complaint.id), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content ?? '',
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
        });
        const data = await res.json();
        verified.value = data.upvoted;
        verifiedCount.value = data.verified_count ?? data.upvotes_count;
    } finally {
        verifying.value = false;
    }
}

const replyForm = useForm({ content: '' });

function submitReply() {
    replyForm.post(replyStore.url(props.complaint.id), {
        onSuccess: () => replyForm.reset('content'),
    });
}

function timeAgo(date: string): string {
    const diff = Date.now() - new Date(date).getTime();
    const days = Math.floor(diff / 86400000);
    if (days === 0) { return 'Today'; }
    if (days === 1) { return 'Yesterday'; }
    if (days < 30) { return `${days}d ago`; }
    return `${Math.floor(days / 30)}mo ago`;
}

const markerColor: Record<string, 'red' | 'amber' | 'green'> = {
    pending: 'red', acknowledged: 'amber',
    in_progress: 'amber', resolved: 'green', rejected: 'red',
};

const singleMarker = (): MapMarker[] => {
    if (!props.complaint.latitude || !props.complaint.longitude) { return []; }
    return [{
        id: props.complaint.id,
        title: props.complaint.title,
        status: props.complaint.status,
        status_label: '',
        marker_color: markerColor[props.complaint.status] ?? 'red',
        lat: props.complaint.latitude,
        lng: props.complaint.longitude,
        category: props.complaint.category?.name,
        category_icon: props.complaint.category?.icon,
        verified_count: verifiedCount.value,
    }];
};
</script>

<template>
    <Head :title="complaint.title" />
    <AppLayout>
        <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6">
            <Link :href="reportsIndex.url()" class="mb-6 inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-neon-yellow transition-colors">
                ← Back to Reports
            </Link>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Main report -->
                <div class="lg:col-span-2 space-y-5">
                    <article class="neon-card rounded-2xl p-6">
                        <!-- Category + Status -->
                        <div class="mb-4 flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/8 border border-white/12 px-3 py-1 text-xs font-bold text-gray-300">
                                {{ complaint.category?.icon }} {{ complaint.category?.name }}
                            </span>
                            <StatusBadge :status="complaint.status" />
                            <span v-if="complaint.pole_number" class="inline-flex items-center gap-1 rounded-full bg-neon-yellow/10 border border-neon-yellow/20 px-3 py-1 text-xs font-bold text-neon-yellow">
                                🪧 Pole {{ complaint.pole_number }}
                            </span>
                        </div>

                        <h1 class="font-black text-2xl leading-tight text-white">{{ complaint.title }}</h1>

                        <!-- Meta -->
                        <div class="mt-3 flex flex-wrap items-center gap-3 text-xs text-gray-500">
                            <div class="flex items-center gap-1.5">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-night-700 border border-neon-yellow/20 text-xs font-bold text-neon-yellow/80">
                                    {{ complaint.user?.name?.[0]?.toUpperCase() ?? '?' }}
                                </span>
                                <span>{{ complaint.user?.name ?? complaint.submitter_name ?? 'Anonymous' }}</span>
                            </div>
                            <span>📍 {{ complaint.district?.name }}</span>
                            <span v-if="complaint.location">🏠 {{ complaint.location }}</span>
                            <span>{{ timeAgo(complaint.created_at) }}</span>
                        </div>

                        <!-- Photo -->
                        <div v-if="complaint.photo" class="mt-5 overflow-hidden rounded-xl border border-white/10">
                            <img :src="`/storage/${complaint.photo}`" :alt="complaint.title" class="w-full object-cover max-h-80" />
                        </div>

                        <!-- Description -->
                        <div v-if="complaint.description" class="mt-5 rounded-xl bg-night-800 border border-white/8 p-4">
                            <p class="text-gray-300 text-sm leading-relaxed whitespace-pre-line">{{ complaint.description }}</p>
                        </div>

                        <!-- Verify button -->
                        <div class="mt-5 flex items-center gap-4 pt-4 border-t border-white/8">
                            <button
                                :disabled="!user || verifying"
                                class="flex items-center gap-2 rounded-xl px-5 py-2.5 font-bold text-sm transition-all disabled:cursor-not-allowed disabled:opacity-50"
                                :class="verified
                                    ? 'bg-neon-green/20 border border-neon-green/40 text-neon-green'
                                    : 'bg-night-800 border border-white/15 text-gray-300 hover:border-neon-green/40 hover:text-neon-green'"
                                @click="toggleVerify"
                            >
                                <span>✅</span>
                                <span>{{ verified ? 'Verified' : 'Verify' }}</span>
                                <span class="font-black">{{ verifiedCount }}</span>
                            </button>
                            <span class="text-xs text-gray-600">👁️ {{ complaint.views_count }} views</span>
                            <span v-if="!user" class="text-xs text-gray-600">
                                <Link :href="login.url()" class="text-neon-yellow font-semibold hover:underline">Login</Link> to verify
                            </span>
                        </div>
                    </article>

                    <!-- Map (only if coordinates exist) -->
                    <div v-if="complaint.latitude && complaint.longitude" class="neon-card rounded-2xl p-4">
                        <h2 class="font-black text-sm text-white mb-3 uppercase tracking-wide">📍 Location on Map</h2>
                        <div class="rounded-xl overflow-hidden border border-white/10" style="height:220px;">
                            <ClientOnly>
                                <StreetLightMap
                                    height="220px"
                                    :markers="singleMarker()"
                                    :interactive="true"
                                />
                            </ClientOnly>
                        </div>
                        <p class="mt-2 text-xs text-gray-600">
                            {{ complaint.latitude?.toFixed(5) }}, {{ complaint.longitude?.toFixed(5) }}
                        </p>
                    </div>

                    <!-- Comments -->
                    <div class="neon-card rounded-2xl p-5">
                        <h2 class="mb-4 font-black text-base text-white">
                            💬 Official Responses ({{ complaint.replies?.length ?? 0 }})
                        </h2>

                        <div v-if="complaint.replies?.length" class="space-y-3">
                            <div
                                v-for="reply in complaint.replies"
                                :key="reply.id"
                                class="rounded-xl p-4"
                                :class="reply.is_official
                                    ? 'bg-neon-yellow/5 border border-neon-yellow/20'
                                    : 'bg-night-800 border border-white/8'"
                            >
                                <div class="flex items-center gap-2 mb-2">
                                    <span
                                        class="flex h-6 w-6 items-center justify-center rounded-full text-xs font-black"
                                        :class="reply.is_official ? 'bg-neon-yellow text-night-900' : 'bg-night-700 border border-white/15 text-gray-300'"
                                    >{{ reply.user?.name?.[0]?.toUpperCase() }}</span>
                                    <span class="font-bold text-sm text-white">{{ reply.user?.name }}</span>
                                    <span v-if="reply.is_official" class="rounded-full bg-neon-yellow/20 border border-neon-yellow/30 px-2 py-0.5 text-xs font-bold text-neon-yellow">Official</span>
                                    <span class="ml-auto text-xs text-gray-600">{{ timeAgo(reply.created_at) }}</span>
                                </div>
                                <p class="text-gray-300 text-sm leading-relaxed">{{ reply.content }}</p>
                            </div>
                        </div>
                        <p v-else class="py-6 text-center text-gray-600 text-sm">No official response yet.</p>

                        <!-- Reply form -->
                        <div v-if="user" class="mt-4 pt-4 border-t border-white/8">
                            <form @submit.prevent="submitReply">
                                <textarea
                                    v-model="replyForm.content"
                                    rows="3"
                                    required
                                    class="w-full rounded-xl border border-white/15 bg-night-800 px-4 py-3 text-sm font-medium text-white placeholder-gray-600 focus:border-neon-yellow/40 focus:outline-none resize-none"
                                    placeholder="Write a comment..."
                                />
                                <button
                                    type="submit"
                                    :disabled="replyForm.processing"
                                    class="mt-3 rounded-xl bg-night-700 border border-white/15 px-5 py-2 text-sm font-bold text-white hover:border-neon-yellow/30 hover:text-neon-yellow disabled:opacity-50 transition-colors"
                                >
                                    {{ replyForm.processing ? 'Posting...' : 'Post Comment' }}
                                </button>
                            </form>
                        </div>
                        <div v-else class="mt-4 pt-4 border-t border-white/8 text-center text-sm text-gray-600">
                            <Link :href="login.url()" class="font-bold text-neon-yellow hover:underline">Login</Link> to comment.
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="space-y-4">
                    <div class="neon-card rounded-2xl p-4">
                        <h3 class="mb-3 font-black text-xs uppercase tracking-wider text-gray-500">Status</h3>
                        <StatusBadge :status="complaint.status" />
                    </div>

                    <div class="neon-card rounded-2xl p-4">
                        <h3 class="mb-3 font-black text-xs uppercase tracking-wider text-gray-500">Stats</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">✅ Verified</span>
                                <span class="font-black text-neon-yellow">{{ verifiedCount }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">👁️ Views</span>
                                <span class="font-black text-white">{{ complaint.views_count }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">💬 Comments</span>
                                <span class="font-black text-white">{{ complaint.replies?.length ?? 0 }}</span>
                            </div>
                        </div>
                    </div>

                    <div v-if="complaint.representative" class="neon-card rounded-2xl p-4">
                        <h3 class="mb-3 font-black text-xs uppercase tracking-wider text-gray-500">Assigned Officer</h3>
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-neon-yellow/15 border border-neon-yellow/25 font-black text-neon-yellow">
                                {{ complaint.representative.user?.name?.[0]?.toUpperCase() }}
                            </div>
                            <div>
                                <div class="font-bold text-white text-sm">{{ complaint.representative.user?.name }}</div>
                                <div class="text-xs text-gray-500">
                                    {{ complaint.representative.constituency?.type?.toUpperCase() }} ·
                                    {{ complaint.representative.constituency?.name }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-if="complaint.category" class="neon-card rounded-2xl p-4">
                        <h3 class="mb-3 font-black text-xs uppercase tracking-wider text-gray-500">Issue Type</h3>
                        <div class="flex items-center gap-2">
                            <span class="text-2xl">{{ complaint.category.icon }}</span>
                            <span class="font-bold text-white text-sm">{{ complaint.category.name }}</span>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </AppLayout>
</template>
