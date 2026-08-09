<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';
import Pagination from '@/Components/App/Pagination.vue';
import DeleteButton from '@/Components/App/DeleteButton.vue';

defineProps({
    institutes: { type: Object, required: true },
});
</script>

<template>
    <AppLayout>
        <Head title="Institutes" />

        <PageHeader title="Institutes" subtitle="Manage institute profiles">
            <template #actions>
                <Link
                    :href="route('app.institute.create')"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                >
                    Add New Institute
                </Link>
            </template>
        </PageHeader>

        <FlashMessage />

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800/50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Slug</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Phone</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Email</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <tr v-for="institute in institutes.data" :key="institute.id">
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ institute.name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ institute.slug || '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ institute.phone || '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ institute.email || '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <div class="flex items-center gap-2">
                                    <Link
                                        :href="route('app.institute.show', institute.id)"
                                        class="rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-600 hover:bg-indigo-100 dark:bg-indigo-900/40 dark:text-indigo-300 dark:hover:bg-indigo-900/60"
                                    >
                                        View
                                    </Link>
                                    <Link
                                        :href="route('app.institute.edit', institute.id)"
                                        class="rounded-lg bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                                    >
                                        Edit
                                    </Link>
                                    <DeleteButton :href="route('app.institute.destroy', institute.id)" />
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!institutes.data.length">
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">No institutes found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <Pagination :links="institutes.links" />
    </AppLayout>
</template>
