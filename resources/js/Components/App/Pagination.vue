<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: { type: Array, default: () => [] },
});
</script>

<template>
    <nav v-if="links.length > 3" class="mt-6 flex flex-wrap items-center gap-1 text-sm">
        <template v-for="(link, index) in links" :key="index">
            <Link
                v-if="link.url"
                :href="link.url"
                preserve-scroll
                class="rounded-lg px-3 py-1.5 font-medium transition"
                :class="link.active ? 'bg-indigo-600 text-white' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700'"
            >
                <span v-if="link.label.includes('&laquo;')">‹</span>
                <span v-else-if="link.label.includes('&raquo;')">›</span>
                <span v-else v-html="link.label" />
            </Link>
            <span
                v-else
                class="cursor-not-allowed px-3 py-1.5 text-gray-400 dark:text-gray-500"
                :class="link.active ? 'bg-indigo-600 text-white' : ''"
            >
                <span v-html="link.label" />
            </span>
        </template>
    </nav>
</template>
