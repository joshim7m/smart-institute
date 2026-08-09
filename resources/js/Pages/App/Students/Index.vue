<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import Card from '@/Components/App/Card.vue';
import Pagination from '@/Components/App/Pagination.vue';
import DeleteButton from '@/Components/App/DeleteButton.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';
import StatusBadge from '@/Components/App/StatusBadge.vue';
import { Eye, Pencil } from 'lucide-vue-next';
import ActionLink from '@/Components/App/ActionLink.vue';
import { formatDate } from '@/utils/date.js';

const props = defineProps({
    students: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
    trades: { type: Array, default: () => [] },
});

const search = ref(props.filters.search ?? '');
const selectedTrade = ref(props.filters.trade_id ?? '');

let timer;
const handleSearch = () => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        applyFilters();
    }, 300);
};

const applyFilters = () => {
    router.get(
        route('app.students.index'),
        { search: search.value, trade_id: selectedTrade.value },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};
</script>

<template>
    <AppLayout>
        <Head title="Students" />

        <FlashMessage />

        <PageHeader title="Students" subtitle="Manage institute students">
            <template #actions>
                <Link
                    :href="route('app.students.create')"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                >
                    Add New
                </Link>
            </template>
        </PageHeader>

        <Card>
            <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <input
                    v-model="search"
                    type="search"
                    placeholder="Search students..."
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                    @input="handleSearch"
                />
                <select
                    v-model="selectedTrade"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100"
                    @change="applyFilters"
                >
                    <option value="">All Trades</option>
                    <option v-for="trade in trades" :key="trade.id" :value="trade.id">{{ trade.name }}</option>
                </select>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800/50">
                        <tr>
                            <th class="w-12 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Mobile</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Trade</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Joining Date</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <tr v-for="(student, index) in students.data" :key="student.id">
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ (students.current_page - 1) * students.per_page + index + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ student.name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ student.mobile ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ student.trade?.name ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ formatDate(student.joining_date) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <StatusBadge :status="student.is_active ? 'active' : 'inactive'" />
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <div class="flex items-center gap-2">
                                    <ActionLink :href="route('app.students.show', student.id)" label="View" color="blue"><Eye class="h-4 w-4" /></ActionLink>
                                    <ActionLink :href="route('app.students.edit', student.id)" label="Edit" color="amber"><Pencil class="h-4 w-4" /></ActionLink>
                                    <DeleteButton :href="route('app.students.destroy', student.id)" />
                                </div>
                            </td>
                        </tr>
                        <tr v-if="students.data.length === 0">
                            <td colspan="7" class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">No students found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <Pagination :links="students.links" />
        </Card>
    </AppLayout>
</template>
