<script setup>
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Trash2 } from 'lucide-vue-next';

const props = defineProps({
    href: { type: String, required: true },
    message: { type: String, default: 'Are you sure you want to delete this item?' },
    label: { type: String, default: 'Delete' },
});

const confirming = ref(false);
</script>

<template>
    <div class="relative inline-block">
        <button
            type="button"
            class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-red-50 text-red-600 transition hover:bg-red-100 dark:bg-red-500/10 dark:text-red-400 dark:hover:bg-red-500/20"
            :title="label"
            :aria-label="label"
            @click="confirming = true"
        >
            <Trash2 class="h-4 w-4" />
        </button>

        <div
            v-if="confirming"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
            @click.self="confirming = false"
        >
            <div class="w-full max-w-sm rounded-xl bg-white p-6 shadow-xl dark:bg-gray-800 dark:text-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Confirm Deletion</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">{{ message }}</p>
                <div class="mt-6 flex justify-end gap-3">
                    <button
                        type="button"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                        @click="confirming = false"
                    >
                        Cancel
                    </button>
                    <Link
                        :href="href"
                        method="delete"
                        as="button"
                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700"
                    >
                        Delete
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
