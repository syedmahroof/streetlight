<script setup lang="ts">
defineProps<{ status: string }>();

const labels: Record<string, string> = {
    pending:      'Reported',
    acknowledged: 'Verified',
    in_progress:  'Under Repair',
    resolved:     'Fixed',
    rejected:     'Invalid',
};

const icons: Record<string, string> = {
    pending:      '🔴',
    acknowledged: '🟡',
    in_progress:  '🔧',
    resolved:     '🟢',
    rejected:     '⚫',
};
</script>

<template>
    <span
        class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold"
        :class="`status-${status}`"
    >
        <span>{{ icons[status] ?? '💡' }}</span>
        {{ labels[status] ?? status }}
    </span>
</template>
