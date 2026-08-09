<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Pencil } from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';
import Pagination from '@/Components/App/Pagination.vue';
import DeleteButton from '@/Components/App/DeleteButton.vue';
import ActionLink from '@/Components/App/ActionLink.vue';
import { useDebouncedSearch } from '@/composables/useDebouncedSearch.js';

const props = defineProps({
    categories: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const { search, onInput } = useDebouncedSearch('app.expense-categories.index', props.filters?.search);
</script>

<template>
    <AppLayout>
        <Head title="Expense Categories" />

        <PageHeader title="Expense Categories" subtitle="Organize expenses into categories">
            <template #actions>
                <Link
                    :href="route('app.expense-categories.create')"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                >
                    Add New Category
                </Link>
            </template>
        </PageHeader>

        <FlashMessage />

        <div class="mb-4">
            <input
                type="search"
                v-model="search"
                @input="onInput"
                placeholder="Search categories..."
                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400 sm:max-w-xs"
            />
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800/50">
                        <tr>
                            <th class="w-12 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Slug</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Expenses</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <tr v-for="(category, index) in categories.data" :key="category.id">
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ (categories.current_page - 1) * categories.per_page + index + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ category.name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ category.slug }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ category.expenses_count }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <div class="flex items-center gap-2">
                                    <ActionLink :href="route('app.expense-categories.edit', category.id)" label="Edit" color="amber"><Pencil class="h-4 w-4" /></ActionLink>
                                    <DeleteButton :href="route('app.expense-categories.destroy', category.id)" />
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!categories.data.length">
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">No categories found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <Pagination :links="categories.links" />
    </AppLayout>
</template>
