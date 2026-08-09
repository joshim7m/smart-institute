<script setup>
import { reactive } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Pencil } from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';
import StatCard from '@/Components/App/StatCard.vue';
import Pagination from '@/Components/App/Pagination.vue';
import DeleteButton from '@/Components/App/DeleteButton.vue';
import ActionLink from '@/Components/App/ActionLink.vue';
import { formatDate } from '@/utils/date.js';

const props = defineProps({
    expenses: { type: Object, required: true },
    categories: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
    total: { type: [Number, String], default: 0 },
});

const filters = reactive({
    search: props.filters.search ?? '',
    category_id: props.filters.category_id ?? '',
    from: props.filters.from ?? '',
    to: props.filters.to ?? '',
});

let timer;
const debouncedSearch = () => {
    clearTimeout(timer);
    timer = setTimeout(applyFilters, 300);
};

const applyFilters = () => {
    router.get(route('app.expenses.index'), filters, { preserveState: true, preserveScroll: true, replace: true });
};

const resetFilters = () => {
    filters.search = '';
    filters.category_id = '';
    filters.from = '';
    filters.to = '';
    applyFilters();
};

const formatMoney = (value) =>
    value === null || value === undefined || value === ''
        ? '—'
        : Number(value).toLocaleString(undefined, { maximumFractionDigits: 2 });
</script>

<template>
    <AppLayout>
        <Head title="Expenses" />

        <PageHeader title="Expenses" subtitle="Track institute expenses">
            <template #actions>
                <Link
                    :href="route('app.expenses.create')"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                >
                    Add New Expense
                </Link>
            </template>
        </PageHeader>

        <FlashMessage />

        <StatCard label="Total Expenses" :value="formatMoney(total)" icon="৳" class="mb-6" />

        <div class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
            <div class="border-b border-gray-200 px-4 py-4 dark:border-gray-700">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
                    <div class="lg:col-span-2">
                        <input
                            v-model="filters.search"
                            type="text"
                            placeholder="Search by name..."
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                            @input="debouncedSearch"
                        />
                    </div>
                    <div>
                        <select
                            v-model="filters.category_id"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100"
                        >
                            <option value="">All Categories</option>
                            <option v-for="category in categories" :key="category.id" :value="category.id">
                                {{ category.name }}
                            </option>
                        </select>
                    </div>
                    <div>
                        <input
                            v-model="filters.from"
                            type="date"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100"
                        />
                    </div>
                    <div>
                        <input
                            v-model="filters.to"
                            type="date"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100"
                        />
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-3">
                    <button
                        type="button"
                        class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                        @click="applyFilters"
                    >
                        Filter
                    </button>
                    <button
                        type="button"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                        @click="resetFilters"
                    >
                        Reset
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800/50">
                        <tr>
                            <th class="w-12 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Category</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Amount</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Description</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <tr v-for="(expense, index) in expenses.data" :key="expense.id">
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ (expenses.current_page - 1) * expenses.per_page + index + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ expense.name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ expense.category?.name || '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ formatMoney(expense.amount) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ formatDate(expense.expense_date) }}</td>
                            <td class="max-w-xs truncate px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ expense.description || '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <div class="flex items-center gap-2">
                                    <ActionLink :href="route('app.expenses.edit', expense.id)" label="Edit" color="amber"><Pencil class="h-4 w-4" /></ActionLink>
                                    <DeleteButton :href="route('app.expenses.destroy', expense.id)" />
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!expenses.data.length">
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">No expenses found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <Pagination :links="expenses.links" />
    </AppLayout>
</template>
