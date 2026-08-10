<script setup>
defineProps({
    label: { type: String, required: true },
    value: { type: [String, Number], required: true },
    icon: { type: [String, Object, Function], default: '' },
    tint: {
        type: String,
        default: 'bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10 dark:text-indigo-400',
    },
});
</script>

<template>
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ label }}</div>
                <div class="mt-2 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ value }}</div>
            </div>
            <span v-if="icon" class="flex h-11 w-11 items-center justify-center rounded-lg" :class="tint">
                <component :is="icon" v-if="typeof icon !== 'string'" class="h-5 w-5" />
                <template v-else>{{ icon }}</template>
            </span>
        </div>
    </div>
</template>
