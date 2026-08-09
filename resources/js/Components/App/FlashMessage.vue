<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const flash = computed(() => page.props.flash);
</script>

<template>
    <div v-if="flash.success || flash.error || flash.status" class="mb-6 space-y-3">
        <div
            v-if="flash.success"
            class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800 dark:border-green-700 dark:bg-green-900/40 dark:text-green-300"
        >
            {{ flash.success }}
        </div>
        <div
            v-if="flash.error"
            class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:border-red-700 dark:bg-red-900/40 dark:text-red-300"
        >
            {{ flash.error }}
        </div>
        <div
            v-if="flash.status"
            class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm font-medium text-blue-800 dark:border-blue-700 dark:bg-blue-900/40 dark:text-blue-300"
        >
            {{ flash.status }}
        </div>
    </div>
</template>
