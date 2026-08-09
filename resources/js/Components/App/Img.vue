<script setup>
import { computed } from 'vue';

const props = defineProps({
    src: { type: String, default: '' },
    alt: { type: String, default: '' },
    className: { type: String, default: '' },
});

const url = computed(() => {
    if (!props.src) return '';
    if (props.src.startsWith('http') || props.src.startsWith('/')) return props.src;
    return '/storage/' + props.src;
});
</script>

<template>
    <img v-if="url" :src="url" :alt="alt" :class="className" />
    <div v-else :class="[className, 'flex items-center justify-center bg-gray-200 text-gray-400 dark:bg-gray-700 dark:text-gray-500']">
        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M4 5h16a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V7a2 2 0 012-2zm0 4v8h16V9l-4 4-3-3-4 4-5-5z"/><circle cx="8.5" cy="11" r="1.5"/></svg>
    </div>
</template>
