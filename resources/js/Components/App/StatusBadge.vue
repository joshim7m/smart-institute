<script setup>
defineProps({
    status: { type: String, required: true },
});

const colors = {
    pending: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-500/10 dark:text-yellow-400',
    approved: 'bg-green-100 text-green-800 dark:bg-green-500/10 dark:text-green-400',
    rejected: 'bg-red-100 text-red-800 dark:bg-red-500/10 dark:text-red-400',
    active: 'bg-green-100 text-green-800 dark:bg-green-500/10 dark:text-green-400',
    inactive: 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300',
};
</script>

<template>
    <span
        class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize"
        :class="colors[status] ?? 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'"
    >
        {{ status }}
    </span>
</template>
