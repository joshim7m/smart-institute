<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    href: { type: String, required: true },
    label: { type: String, required: true },
    color: {
        type: String,
        default: 'blue',
        validator: (value) => ['blue', 'amber', 'indigo', 'emerald', 'gray'].includes(value),
    },
});

const colorClasses = {
    blue: 'bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-500/10 dark:text-blue-400 dark:hover:bg-blue-500/20',
    amber: 'bg-amber-50 text-amber-600 hover:bg-amber-100 dark:bg-amber-500/10 dark:text-amber-400 dark:hover:bg-amber-500/20',
    indigo: 'bg-indigo-50 text-indigo-600 hover:bg-indigo-100 dark:bg-indigo-500/10 dark:text-indigo-400 dark:hover:bg-indigo-500/20',
    emerald: 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-500/10 dark:text-emerald-400 dark:hover:bg-emerald-500/20',
    gray: 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600',
};

const classes = computed(() => colorClasses[props.color]);
</script>

<template>
    <Link
        :href="href"
        class="inline-flex h-8 w-8 items-center justify-center rounded-lg transition"
        :class="classes"
        :title="label"
        :aria-label="label"
    >
        <slot />
    </Link>
</template>
