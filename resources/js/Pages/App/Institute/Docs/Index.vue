<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';
import DeleteButton from '@/Components/App/DeleteButton.vue';
import { formatDate } from '@/utils/date.js';

const props = defineProps({
    institute: { type: Object, required: true },
    docs: { type: Array, default: () => [] },
});

const docs = computed(() => (props.docs.length ? props.docs : props.institute.legal_documents ?? []));

const fileName = (path) => (path ? String(path).split('/').pop() : '—');
</script>

<template>
    <AppLayout>
        <Head title="Legal Documents" />

        <PageHeader title="Legal Documents" :subtitle="institute.name">
            <template #actions>
                <Link
                    :href="route('app.institute.docs.create', institute.id)"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                >
                    Add New Document
                </Link>
                <Link
                    :href="route('app.institute.show', institute.id)"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Back to Institute
                </Link>
            </template>
        </PageHeader>

        <FlashMessage />

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800/50">
                        <tr>
                            <th class="w-12 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Title</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">File</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Uploaded</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                        <tr v-for="(doc, index) in docs" :key="doc.id">
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ index + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ doc.document_name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <a
                                    :href="'/storage/' + doc.file_path"
                                    target="_blank"
                                    class="text-indigo-600 hover:underline dark:text-indigo-400"
                                >
                                    {{ fileName(doc.file_path) }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ formatDate(doc.created_at) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <div class="flex items-center gap-2">
                                    <DeleteButton :href="route('app.institute.docs.destroy', [institute.id, doc.id])" />
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!docs.length">
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">No documents uploaded.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
