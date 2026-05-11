<script setup lang="ts">
import type { Flash } from '@/types/auth';
import { ref, watch } from 'vue';

const props = defineProps<{ flash: Flash }>();

const visible = ref(false);

watch(
    () => props.flash,
    (val) => {
        if (val?.success || val?.error) {
            visible.value = true;
            setTimeout(() => (visible.value = false), 4000);
        }
    },
    { immediate: true },
);
</script>

<template>
    <Transition
        enter-active-class="transition duration-300 ease-out"
        enter-from-class="-translate-y-4 opacity-0"
        enter-to-class="translate-y-0 opacity-100"
        leave-active-class="transition duration-200 ease-in"
        leave-from-class="translate-y-0 opacity-100"
        leave-to-class="-translate-y-4 opacity-0"
    >
        <div v-if="visible && (flash?.success || flash?.error)" class="fixed top-4 right-4 z-[100] max-w-sm">
            <div
                class="neon-card rounded-xl px-5 py-4 font-semibold text-sm shadow-2xl"
                :class="flash?.success ? 'border-neon-green/60 text-neon-green' : 'border-neon-red/60 text-neon-red'"
            >
                {{ flash?.success ?? flash?.error }}
            </div>
        </div>
    </Transition>
</template>
