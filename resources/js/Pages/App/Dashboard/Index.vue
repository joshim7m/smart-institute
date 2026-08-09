<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import Card from '@/Components/App/Card.vue';
import StatCard from '@/Components/App/StatCard.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';

const props = defineProps({
    stats: { type: Object, required: true },
    recentStudents: { type: Array, default: () => [] },
    recentExpenses: { type: Array, default: () => [] },
});

const money = (value) => Number(value ?? 0).toLocaleString(undefined, {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
});

const statCards = computed(() => [
    { label: 'Trades', value: props.stats.trades ?? 0 },
    { label: 'Active Trades', value: props.stats.activeTrades ?? 0 },
    { label: 'Trainers', value: props.stats.trainers ?? 0 },
    { label: 'Students', value: props.stats.students ?? 0 },
    { label: 'Active Students', value: props.stats.activeStudents ?? 0 },
    { label: 'Employees', value: props.stats.employees ?? 0 },
    { label: 'Assets', value: props.stats.assets ?? 0 },
    { label: 'Total Expenses', value: money(props.stats.totalExpenses) },
    { label: 'This Month Expenses', value: money(props.stats.monthExpenses) },
    { label: 'Pending Admissions', value: props.stats.pendingAdmissions ?? 0 },
    { label: 'Pending Trainer Applications', value: props.stats.pendingTrainerForms ?? 0 },
]);
</script>

<template>
    <AppLayout>
        <Head title="Dashboard" />

        <FlashMessage />

        <PageHeader title="Dashboard" subtitle="Overview of the institute at a glance" />

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            <StatCard
                v-for="card in statCards"
                :key="card.label"
                :label="card.label"
                :value="card.value"
            />
        </div>

        <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
            <Card title="Recent Students">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-800/50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Name</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Trade</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Mobile</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Joining Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                            <tr v-for="student in recentStudents" :key="student.id">
                                <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ student.name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ student.trade?.name ?? '—' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ student.mobile ?? '—' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ student.joining_date ?? '—' }}</td>
                            </tr>
                            <tr v-if="recentStudents.length === 0">
                                <td colspan="4" class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">No students found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Card>

            <Card title="Recent Expenses">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-800/50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Name</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Category</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Amount</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                            <tr v-for="expense in recentExpenses" :key="expense.id">
                                <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ expense.name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ expense.category?.name ?? '—' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ Number(expense.amount).toLocaleString() }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ expense.expense_date }}</td>
                            </tr>
                            <tr v-if="recentExpenses.length === 0">
                                <td colspan="4" class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">No expenses found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Card>
        </div>
    </AppLayout>
</template>
