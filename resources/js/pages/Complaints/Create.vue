<script setup lang="ts">
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import ClientOnly from '@/components/ClientOnly.vue';
import StreetLightMap from '@/components/StreetLightMap.vue';
import type { Auth, Category, District } from '@/types/auth';
import { store as complaintsStore } from '@/routes/complaints/index';

const page = usePage<{ auth: Auth }>();
const user = computed(() => page.props.auth?.user);

defineProps<{
    categories: Category[];
    districts: District[];
}>();

const form = useForm({
    title: '',
    description: '',
    category_id: '',
    district_id: '',
    location: '',
    latitude: null as number | null,
    longitude: null as number | null,
    pole_number: '',
    photo: null as File | null,
    is_public: true,
    submitter_name: '',
    submitter_phone: '',
});

const photoPreview = ref<string | null>(null);
const fileInput = ref<HTMLInputElement | null>(null);
const mapPicked = ref(false);

function onPhotoChange(e: Event) {
    const file = (e.target as HTMLInputElement).files?.[0];
    if (!file) { return; }
    form.photo = file;
    const reader = new FileReader();
    reader.onload = (ev) => { photoPreview.value = ev.target?.result as string; };
    reader.readAsDataURL(file);
}

function onMapPick(lat: number, lng: number) {
    form.latitude = lat;
    form.longitude = lng;
    mapPicked.value = true;
}

function submit() {
    form.post(complaintsStore.url());
}
</script>

<template>
    <Head title="Report a Street Light — VelichamKerala" />
    <AppLayout>
        <!-- Page header -->
        <div class="border-b border-neon-yellow/15 bg-night-900 py-8">
            <div class="mx-auto max-w-3xl px-4 sm:px-6">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-neon-yellow/15 border border-neon-yellow/30 text-3xl" style="box-shadow:0 0 16px rgba(250,204,21,0.15);">
                        💡
                    </div>
                    <div>
                        <h1 class="font-black text-2xl text-white">Report a Street Light</h1>
                        <p class="text-gray-400 text-sm mt-0.5">Help us fix broken lights across Kerala</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
            <form @submit.prevent="submit" class="space-y-5">

                <!-- Issue details -->
                <div class="neon-card rounded-2xl p-5">
                    <h2 class="mb-4 font-black text-base text-white">Issue Details</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="mb-1.5 block font-bold text-xs text-gray-400 uppercase tracking-wide">Issue Type *</label>
                            <select
                                v-model="form.category_id"
                                required
                                class="w-full rounded-xl border border-white/15 bg-night-800 px-4 py-3 font-medium text-white focus:border-neon-yellow/50 focus:outline-none focus:ring-1 focus:ring-neon-yellow/30 appearance-none"
                            >
                                <option value="" class="text-gray-400">Select issue type...</option>
                                <option v-for="c in categories" :key="c.id" :value="String(c.id)" class="bg-night-800">
                                    {{ c.icon }} {{ c.name }}
                                </option>
                            </select>
                            <p v-if="form.errors.category_id" class="mt-1 text-xs font-semibold text-neon-red">{{ form.errors.category_id }}</p>
                        </div>

                        <div>
                            <label class="mb-1.5 block font-bold text-xs text-gray-400 uppercase tracking-wide">Brief Description *</label>
                            <input
                                v-model="form.title"
                                type="text"
                                required
                                maxlength="255"
                                class="w-full rounded-xl border border-white/15 bg-night-800 px-4 py-3 font-medium text-white placeholder-gray-600 focus:border-neon-yellow/50 focus:outline-none focus:ring-1 focus:ring-neon-yellow/30"
                                placeholder="e.g. Street light near Kochi Railway Station not working"
                            />
                            <p v-if="form.errors.title" class="mt-1 text-xs font-semibold text-neon-red">{{ form.errors.title }}</p>
                        </div>

                        <div>
                            <label class="mb-1.5 block font-bold text-xs text-gray-400 uppercase tracking-wide">Additional Details</label>
                            <textarea
                                v-model="form.description"
                                rows="3"
                                maxlength="5000"
                                class="w-full rounded-xl border border-white/15 bg-night-800 px-4 py-3 font-medium text-white placeholder-gray-600 focus:border-neon-yellow/50 focus:outline-none focus:ring-1 focus:ring-neon-yellow/30 resize-none"
                                placeholder="Describe how long it has been broken, any safety concerns..."
                            />
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block font-bold text-xs text-gray-400 uppercase tracking-wide">Pole Number <span class="normal-case text-gray-600">(optional)</span></label>
                                <input
                                    v-model="form.pole_number"
                                    type="text"
                                    maxlength="50"
                                    class="w-full rounded-xl border border-white/15 bg-night-800 px-4 py-3 font-medium text-white placeholder-gray-600 focus:border-neon-yellow/50 focus:outline-none focus:ring-1 focus:ring-neon-yellow/30"
                                    placeholder="e.g. KL-2847"
                                />
                            </div>
                            <div>
                                <label class="mb-1.5 block font-bold text-xs text-gray-400 uppercase tracking-wide">District *</label>
                                <select
                                    v-model="form.district_id"
                                    required
                                    class="w-full rounded-xl border border-white/15 bg-night-800 px-4 py-3 font-medium text-white focus:border-neon-yellow/50 focus:outline-none focus:ring-1 focus:ring-neon-yellow/30 appearance-none"
                                >
                                    <option value="" class="text-gray-400">Select district...</option>
                                    <option v-for="d in districts" :key="d.id" :value="String(d.id)" class="bg-night-800">{{ d.name }}</option>
                                </select>
                                <p v-if="form.errors.district_id" class="mt-1 text-xs font-semibold text-neon-red">{{ form.errors.district_id }}</p>
                            </div>
                        </div>

                        <div>
                            <label class="mb-1.5 block font-bold text-xs text-gray-400 uppercase tracking-wide">Landmark / Address <span class="normal-case text-gray-600">(optional)</span></label>
                            <input
                                v-model="form.location"
                                type="text"
                                class="w-full rounded-xl border border-white/15 bg-night-800 px-4 py-3 font-medium text-white placeholder-gray-600 focus:border-neon-yellow/50 focus:outline-none focus:ring-1 focus:ring-neon-yellow/30"
                                placeholder="Near St. Mary's church, Main Road..."
                            />
                        </div>
                    </div>
                </div>

                <!-- Map pin picker -->
                <div class="neon-card rounded-2xl p-5">
                    <div class="mb-3 flex items-center justify-between">
                        <div>
                            <h2 class="font-black text-base text-white">Pin on Map</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Click anywhere on the map to drop a pin at the exact light location</p>
                        </div>
                        <div v-if="mapPicked" class="flex items-center gap-1.5 rounded-full bg-neon-green/15 border border-neon-green/30 px-3 py-1 text-xs font-bold text-neon-green">
                            ✓ Pinned
                        </div>
                    </div>

                    <div class="rounded-xl overflow-hidden border border-white/10" style="height:280px;">
                        <ClientOnly>
                            <StreetLightMap
                                height="280px"
                                :markers="[]"
                                :interactive="true"
                                :pick-mode="true"
                                :initial-lat="form.latitude"
                                :initial-lng="form.longitude"
                                @pick="onMapPick"
                            />
                        </ClientOnly>
                    </div>

                    <div v-if="form.latitude && form.longitude" class="mt-2 flex items-center gap-2 text-xs text-gray-500">
                        <span class="text-neon-yellow">📍</span>
                        <span>{{ form.latitude.toFixed(5) }}, {{ form.longitude.toFixed(5) }}</span>
                        <button type="button" @click="form.latitude = null; form.longitude = null; mapPicked = false;" class="ml-auto text-gray-600 hover:text-neon-red transition-colors">
                            ✕ Clear
                        </button>
                    </div>
                    <p v-else class="mt-2 text-xs text-gray-600 text-center">
                        Tap the map to mark the exact location
                    </p>
                </div>

                <!-- Photo upload -->
                <div class="neon-card rounded-2xl p-5">
                    <h2 class="mb-3 font-black text-base text-white">Upload Photo <span class="font-normal text-gray-500 text-sm">(optional)</span></h2>
                    <div
                        class="flex flex-col items-center justify-center rounded-xl border border-dashed border-white/15 bg-night-800 p-8 cursor-pointer hover:border-neon-yellow/30 hover:bg-night-700/50 transition-colors"
                        @click="fileInput?.click()"
                    >
                        <input ref="fileInput" type="file" accept="image/*" class="hidden" @change="onPhotoChange" />
                        <div v-if="photoPreview" class="w-full">
                            <img :src="photoPreview" alt="Preview" class="mx-auto max-h-48 rounded-xl object-contain" />
                            <p class="mt-3 text-center text-xs font-medium text-gray-500">Click to change photo</p>
                        </div>
                        <div v-else class="text-center">
                            <div class="text-4xl mb-3">📸</div>
                            <p class="font-bold text-gray-400 text-sm">Click to upload a photo</p>
                            <p class="text-xs text-gray-600 mt-1">JPG, PNG, WEBP · Max 5MB</p>
                        </div>
                    </div>
                    <p v-if="form.errors.photo" class="mt-1 text-xs font-semibold text-neon-red">{{ form.errors.photo }}</p>
                </div>

                <!-- Visibility -->
                <div class="neon-card rounded-2xl p-5">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input v-model="form.is_public" type="checkbox" class="mt-0.5 h-4 w-4 rounded border border-white/20 accent-neon-yellow" />
                        <div>
                            <span class="font-bold text-white text-sm">Make this report public</span>
                            <p class="text-xs text-gray-500 mt-0.5">Public reports appear on the live map and can be verified by others.</p>
                        </div>
                    </label>
                </div>

                <!-- Anonymous details -->
                <div v-if="!user" class="neon-card rounded-2xl p-5 border-neon-amber/20">
                    <h2 class="mb-1 font-black text-base text-white">Your Details <span class="font-normal text-gray-500 text-sm">(optional)</span></h2>
                    <p class="mb-4 text-xs text-gray-500">You're reporting anonymously. Providing your details helps officials follow up.</p>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block font-bold text-xs text-gray-400 uppercase tracking-wide">Your Name</label>
                            <input
                                v-model="form.submitter_name"
                                type="text"
                                maxlength="255"
                                class="w-full rounded-xl border border-white/15 bg-night-800 px-4 py-3 font-medium text-white placeholder-gray-600 focus:border-neon-yellow/50 focus:outline-none"
                                placeholder="Your name..."
                            />
                        </div>
                        <div>
                            <label class="mb-1.5 block font-bold text-xs text-gray-400 uppercase tracking-wide">Mobile</label>
                            <div class="flex gap-2">
                                <span class="flex items-center rounded-xl border border-white/10 bg-night-700 px-3 py-3 font-bold text-gray-500 text-sm">+91</span>
                                <input
                                    v-model="form.submitter_phone"
                                    type="tel"
                                    inputmode="numeric"
                                    pattern="[6-9][0-9]{9}"
                                    maxlength="10"
                                    class="flex-1 rounded-xl border border-white/15 bg-night-800 px-4 py-3 font-medium text-white placeholder-gray-600 focus:border-neon-yellow/50 focus:outline-none"
                                    placeholder="9876543210"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full rounded-xl py-4 font-black text-base text-night-900 bg-neon-yellow hover:bg-yellow-300 disabled:opacity-50 transition-all"
                    style="box-shadow:0 0 24px rgba(250,204,21,0.3);"
                >
                    {{ form.processing ? 'Submitting...' : '📍 Submit Street Light Report' }}
                </button>
            </form>
        </div>
    </AppLayout>
</template>
