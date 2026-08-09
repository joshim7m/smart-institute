<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import PageHeader from '@/Components/App/PageHeader.vue';
import Card from '@/Components/App/Card.vue';
import StatCard from '@/Components/App/StatCard.vue';
import StatusBadge from '@/Components/App/StatusBadge.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';

defineProps({
    trainer: { type: Object, required: true },
    trade: { type: Object, default: null },
    students: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({}) },
});
</script>

<template>
    <AppLayout>
        <Head title="Trainer Dashboard" />

        <FlashMessage />

        <PageHeader title="Trainer Dashboard" subtitle="Your assigned trade and students" />

        <Card>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ trainer.user?.name ?? 'Trainer' }}</h3>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-300 dark:text-gray-300">Trade: {{ trade?.name ?? '—' }}</p>
                    <p v-if="trainer.qualification" class="text-sm text-gray-600 dark:text-gray-300">Qualification: {{ trainer.qualification }}</p>
                    <p v-if="trainer.joining_date" class="text-sm text-gray-600 dark:text-gray-300">Joining Date: {{ trainer.joining_date }}</p>
                </div>
                <StatusBadge :status="trainer.is_active ? 'active' : 'inactive'" />
            </div>
        </Card>

        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <StatCard label="Total Students" :value="stats.students ?? 0" />
            <StatCard label="Active Students" :value="stats.activeStudents ?? 0" />
        </div>

        <Card title="Students in Your Trade" class="mt-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800/50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Mobile</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Father's Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Joining Date</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <tr v-for="student in students" :key="student.id">
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ student.name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">">{{ student.mobile ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">">{{ student.detail?.father_name ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">">{{ student.joining_date ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">">
                                <StatusBadge :status="student.is_active ? 'active' : 'inactive'" />
                            </td>
                        </tr>
                        <tr v-if="students.length === 0">
                            <td colspan="5" class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">No students found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </Card>
    </AppLayout>
</template>
