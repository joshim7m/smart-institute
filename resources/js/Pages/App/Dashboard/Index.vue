<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import {
    BookOpen,
    ClipboardList,
    FileText,
    GraduationCap,
    Package,
    Receipt,
    UserCheck,
    Users,
    UsersRound,
    Wallet,
    Wrench,
} from 'lucide-vue-next';
import PageHeader from '@/Components/App/PageHeader.vue';
import Card from '@/Components/App/Card.vue';
import StatCard from '@/Components/App/StatCard.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';
import { formatDate } from '@/utils/date.js';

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
    { label: 'Trades', value: props.stats.trades ?? 0, icon: Wrench, tint: 'bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10 dark:text-indigo-400' },
    { label: 'Active Trades', value: props.stats.activeTrades ?? 0, icon: BookOpen, tint: 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400' },
    { label: 'Trainers', value: props.stats.trainers ?? 0, icon: Users, tint: 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400' },
    { label: 'Students', value: props.stats.students ?? 0, icon: GraduationCap, tint: 'bg-pink-50 text-pink-600 dark:bg-pink-500/10 dark:text-pink-400' },
    { label: 'Active Students', value: props.stats.activeStudents ?? 0, icon: UserCheck, tint: 'bg-sky-50 text-sky-600 dark:bg-sky-500/10 dark:text-sky-400' },
    { label: 'Employees', value: props.stats.employees ?? 0, icon: UsersRound, tint: 'bg-violet-50 text-violet-600 dark:bg-violet-500/10 dark:text-violet-400' },
    { label: 'Assets', value: props.stats.assets ?? 0, icon: Package, tint: 'bg-teal-50 text-teal-600 dark:bg-teal-500/10 dark:text-teal-400' },
    { label: 'Total Expenses', value: money(props.stats.totalExpenses), icon: Wallet, tint: 'bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400' },
    { label: 'This Month Expenses', value: money(props.stats.monthExpenses), icon: Receipt, tint: 'bg-orange-50 text-orange-600 dark:bg-orange-500/10 dark:text-orange-400' },
    { label: 'Pending Admissions', value: props.stats.pendingAdmissions ?? 0, icon: ClipboardList, tint: 'bg-cyan-50 text-cyan-600 dark:bg-cyan-500/10 dark:text-cyan-400' },
    { label: 'Pending Trainer Applications', value: props.stats.pendingTrainerForms ?? 0, icon: FileText, tint: 'bg-lime-50 text-lime-600 dark:bg-lime-500/10 dark:text-lime-400' },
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
                :icon="card.icon"
                :tint="card.tint"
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
                                <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ student.name }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ student.trade?.name ?? '—' }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ student.mobile ?? '—' }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ formatDate(student.joining_date, 'DD-MM-YYYY') }}</td>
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
                                <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ expense.name }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ expense.category?.name ?? '—' }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ Number(expense.amount).toLocaleString() }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ formatDate(expense.expense_date, 'DD-MM-YYYY') }}</td>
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
