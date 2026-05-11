<script setup lang="ts">
const props = defineProps<{ party: string }>();

const META: Record<string, { icon: string; bg: string; text: string; border: string }> = {
    LDF: { icon: '🚩', bg: 'bg-red-600',    text: 'text-white', border: 'border-red-700' },
    UDF: { icon: '✋', bg: 'bg-blue-600',   text: 'text-white', border: 'border-blue-700' },
    BJP: { icon: '🪷', bg: 'bg-orange-500', text: 'text-white', border: 'border-orange-600' },
    INC: { icon: '✋', bg: 'bg-blue-500',   text: 'text-white', border: 'border-blue-600' },
    CPM: { icon: '☭',  bg: 'bg-red-700',    text: 'text-white', border: 'border-red-800' },
    NCP: { icon: '⏱️', bg: 'bg-blue-400',   text: 'text-white', border: 'border-blue-500' },
    IND: { icon: '🏛️', bg: 'bg-gray-500',   text: 'text-white', border: 'border-gray-600' },
};

const DEFAULT = { icon: '🏛️', bg: 'bg-gray-500', text: 'text-white', border: 'border-gray-600' };

const meta = META[props.party?.toUpperCase()] ?? DEFAULT;
</script>

<template>
    <span
        class="inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-xs font-black"
        :class="[meta.bg, meta.text, meta.border]"
    >
        <span>{{ meta.icon }}</span>
        <span>{{ party }}</span>
    </span>
</template>
