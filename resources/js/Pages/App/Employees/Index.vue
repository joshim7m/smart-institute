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
    employees: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const search = ref(props.filters.search ?? '');

let timer;
const handleSearch = () => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get(route('app.employees.index'), { search: search.value }, { preserveState: true, preserveScroll: true, replace: true });
    }, 300);
};
</script>

<template>
    <AppLayout>
        <Head title="Employees" />

        <FlashMessage />

        <PageHeader title="Employees" subtitle="Manage institute employees">
            <template #actions>
                <Link
                    :href="route('app.employees.create')"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                >
                    Add New
                </Link>
            </template>
        </PageHeader>

        <Card>
            <div class="mb-4">
                <input
                    v-model="search"
                    type="search"
                    placeholder="Search employees..."
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400 sm:max-w-xs"
                    @input="handleSearch"
                />
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800/50">
                        <tr>
                            <th class="w-12 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Employee Code</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Designation</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Department</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Joining Date</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <tr v-for="(employee, index) in employees.data" :key="employee.id">
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ (employees.current_page - 1) * employees.per_page + index + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ employee.name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ employee.employee_code }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ employee.designation ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ employee.department ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ formatDate(employee.joining_date) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <StatusBadge :status="employee.is_active ? 'active' : 'inactive'" />
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <div class="flex items-center gap-2">
                                    <ActionLink :href="route('app.employees.show', employee.id)" label="View" color="blue"><Eye class="h-4 w-4" /></ActionLink>
                                    <ActionLink :href="route('app.employees.edit', employee.id)" label="Edit" color="amber"><Pencil class="h-4 w-4" /></ActionLink>
                                    <DeleteButton :href="route('app.employees.destroy', employee.id)" />
                                </div>
                            </td>
                        </tr>
                        <tr v-if="employees.data.length === 0">
                            <td colspan="8" class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">No employees found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <Pagination :links="employees.links" />
        </Card>
    </AppLayout>
</template>
