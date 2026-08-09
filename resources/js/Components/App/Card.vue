<template>
    <div class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div v-if="$slots.header || title" class="border-b border-gray-100 px-6 py-4 dark:border-gray-700">
            <slot name="header">
                <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">{{ title }}</h3>
            </slot>
        </div>
        <div class="px-6 py-5">
            <slot />
        </div>
    </div>
</template>

<script setup>
defineProps({
    title: { type: String, default: '' },
});
</script>
